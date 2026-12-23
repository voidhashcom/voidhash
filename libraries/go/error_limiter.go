package voidhash

import (
	"container/list"
	"sync"
	"time"
)

const (
	// errorsPerKey is how often one error is sent at once, then once a minute.
	errorsPerKey = 5
	// errorsOverall is how often all errors together are sent at once, then
	// once a minute.
	errorsOverall = 30
	// errorKeysCounted is how many different errors are counted at once; the
	// longest unseen is forgotten first.
	errorKeysCounted = 50
)

// errorBucket holds how many more errors may be sent.
type errorBucket struct {
	key        string
	left       int
	refilledAt time.Time
	// omitted counts the errors left out since the last that was sent.
	omitted int
}

// refill gives one send back for every minute that has passed, up to most.
func (b *errorBucket) refill(most int, now time.Time) {
	if now.Before(b.refilledAt) {
		// A clock set back starts the minute again rather than stopping the
		// refill until it catches up.
		b.refilledAt = now
		return
	}
	minutes := now.Sub(b.refilledAt) / time.Minute
	b.left = min(most, b.left+int(min(minutes, errorsOverall)))
	b.refilledAt = b.refilledAt.Add(minutes * time.Minute)
}

// errorLimiter decides which errors are sent, so that one returned in a loop
// floods neither the network nor the project's events. Its zero value is ready
// to use, from any goroutine.
type errorLimiter struct {
	mu      sync.Mutex
	overall *errorBucket
	byKey   map[string]*list.Element
	// seen orders the buckets of byKey, the latest seen first.
	seen list.List
}

// admit reports whether to send an error, and how many like it were left out
// since the last that was sent.
func (l *errorLimiter) admit(key string, now time.Time) (omitted int, ok bool) {
	l.mu.Lock()
	defer l.mu.Unlock()
	if l.overall == nil {
		l.overall = &errorBucket{left: errorsOverall, refilledAt: now}
		l.byKey = map[string]*list.Element{}
	}
	element, counted := l.byKey[key]
	if counted {
		l.seen.MoveToFront(element)
	} else {
		element = l.seen.PushFront(&errorBucket{key: key, left: errorsPerKey, refilledAt: now})
		l.byKey[key] = element
		if oldest := l.seen.Back(); l.seen.Len() > errorKeysCounted {
			delete(l.byKey, l.seen.Remove(oldest).(*errorBucket).key)
		}
	}
	bucket := element.Value.(*errorBucket)
	l.overall.refill(errorsOverall, now)
	bucket.refill(errorsPerKey, now)
	if l.overall.left == 0 || bucket.left == 0 {
		bucket.omitted++
		return 0, false
	}
	l.overall.left--
	bucket.left--
	omitted, bucket.omitted = bucket.omitted, 0
	return omitted, true
}

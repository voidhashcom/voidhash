package voidhash

import (
	"context"
	"errors"
	"fmt"
	"maps"
	"runtime"
	"runtime/debug"
	"strings"
	"sync"
	"time"
)

// ErrorLevel says how bad an error is.
type ErrorLevel string

const (
	// ErrorLevelWarning did not stop what the program was doing.
	ErrorLevelWarning ErrorLevel = "warning"
	// ErrorLevelError is the default.
	ErrorLevelError ErrorLevel = "error"
	// ErrorLevelFatal ended the program.
	ErrorLevelFatal ErrorLevel = "fatal"
)

const (
	maxErrorFrames = 100
	maxErrorCauses = 3
	// unknownPerson is the distinct id of an error nobody is named for. It
	// makes no person.
	unknownPerson = "vh_anon_unknown"
)

// CaptureErrorOptions says about an error what the error itself does not.
type CaptureErrorOptions struct {
	// DistinctID is the person it happened to, as your app identifies them.
	// Without one the error counts for nobody.
	DistinctID string
	// Properties are sent with the error, as with any event. Leave personal
	// data out.
	Properties map[string]any
	// Level defaults to [ErrorLevelError].
	Level ErrorLevel
	// Fingerprint groups the error with every other of the same fingerprint,
	// for errors Voidhash groups too finely or too coarsely.
	Fingerprint string
	// AppVersion is the release of your backend that runs, such as "2.4.0".
	// Studio lists an error's versions by it, and a resolved error opens again
	// when it comes back in a newer one.
	AppVersion string
}

// mainModule is the path of the module the program was built from, or empty
// when the binary does not say.
var mainModule = sync.OnceValue(func() string {
	if info, ok := debug.ReadBuildInfo(); ok {
		return info.Main.Path
	}
	return ""
})

// CaptureError reports an error your code handled, as an $error event that
// Voidhash groups into issues: the error's type, its text, up to three errors
// it wraps, and the stack of this call, as Go errors carry none of their own.
// Voidhash removes credentials, email addresses and similar from the texts
// when they arrive.
//
// An error that repeats is sent five times and then once a minute by each
// client, with a count of those left out. One that is left out, like a nil
// err, returns an empty result and sends nothing.
func (s *EventCaptureService) CaptureError(ctx context.Context, err error, options *CaptureErrorOptions) (*CaptureResult, error) {
	if err == nil {
		return &CaptureResult{}, nil
	}
	if options == nil {
		options = &CaptureErrorOptions{}
	}
	var calls [maxErrorFrames]uintptr
	// Without runtime.Callers and this method.
	stack := calls[:runtime.Callers(2, calls[:])]
	errorType := fmt.Sprintf("%T", err)

	now := time.Now()
	key := options.Fingerprint
	if key == "" {
		key = errorType
		if len(stack) > 0 {
			key = fmt.Sprintf("%s\n%x", errorType, stack[0])
		}
	}
	omitted, ok := s.errors.admit(key, now)
	if !ok {
		return &CaptureResult{}, nil
	}

	properties := make(map[string]any, len(options.Properties)+8)
	maps.Copy(properties, options.Properties)
	properties["$error_type"] = errorType
	// fmt answers for a method that panics, as a nil pointer's may.
	properties["$error_message"] = fmt.Sprint(err)
	properties["$error_level"] = ErrorLevelError
	if options.Level != "" {
		properties["$error_level"] = options.Level
	}
	properties["$error_mechanism"] = "reported"
	properties["$error_stack"] = errorFrames(stack)
	if causes := errorCauses(err); len(causes) > 0 {
		properties["$error_causes"] = causes
	}
	if options.Fingerprint != "" {
		properties["$error_fingerprint"] = options.Fingerprint
	}
	if omitted > 0 {
		properties["$error_omitted"] = omitted
	}
	if options.AppVersion != "" {
		properties["$app_version"] = options.AppVersion
	}
	distinctID := options.DistinctID
	if distinctID == "" {
		distinctID = unknownPerson
		properties["$process_person_profile"] = false
	}
	return s.Capture(ctx, Event{
		Event:      "$error",
		DistinctID: distinctID,
		Properties: properties,
		Timestamp:  now.UTC(),
	})
}

// errorCauses describes the errors err wraps, the nearest first.
func errorCauses(err error) []map[string]any {
	var causes []map[string]any
	for cause := errors.Unwrap(err); cause != nil && len(causes) < maxErrorCauses; cause = errors.Unwrap(cause) {
		causes = append(causes, map[string]any{
			"type":    fmt.Sprintf("%T", cause),
			"message": fmt.Sprint(cause),
		})
	}
	return causes
}

// errorFrames describes the calls of a stack, innermost first.
func errorFrames(stack []uintptr) []map[string]any {
	described := make([]map[string]any, 0, len(stack))
	if len(stack) == 0 {
		return described
	}
	frames := runtime.CallersFrames(stack)
	for {
		call, more := frames.Next()
		module, function := splitFunctionName(call.Function)
		frame := map[string]any{
			"module":   module,
			"function": function,
			"file":     call.File,
			"line":     call.Line,
		}
		if path := mainModule(); path != "" {
			frame["inApp"] = module == "main" || module == path || strings.HasPrefix(module, path+"/")
		}
		described = append(described, frame)
		if !more {
			return described
		}
	}
}

// splitFunctionName splits "example.com/shop/orders.(*Service).Place" into its
// package path and the name in it.
func splitFunctionName(name string) (module, function string) {
	last := strings.LastIndexByte(name, '/') + 1
	dot := strings.IndexByte(name[last:], '.')
	if dot < 0 {
		return "", name
	}
	return name[:last+dot], name[last+dot+1:]
}

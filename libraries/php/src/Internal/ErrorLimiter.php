<?php

namespace Voidhash\Internal;

/**
 * Decides which errors are sent, so that one thrown in a loop floods neither
 * the network nor the project's events. It counts within one process: PHP
 * forgets it with the request, and Voidhash samples what still comes too often.
 *
 * @internal
 */
final class ErrorLimiter
{
    /** One error is sent this often at once, then once a minute. */
    private const PER_ERROR = 5;

    /** All errors together are sent this often at once, then once a minute. */
    private const OVERALL = 30;

    /** How many different errors are counted at once; the longest unseen is forgotten first. */
    private const MAX_COUNTED = 50;

    /** @var array{left: int, refilledAt: int}|null */
    private ?array $overall = null;

    /** @var array<string, array{left: int, refilledAt: int, omitted: int}> in the order they were last seen */
    private array $counted = [];

    /**
     * How many errors like this one were left out since the last that was sent,
     * or null to leave this one out too.
     *
     * @param int $now in seconds
     */
    public function admit(string $key, int $now): ?int
    {
        $overall = self::refill($this->overall ?? ['left' => self::OVERALL, 'refilledAt' => $now], self::OVERALL, $now);
        $bucket = $this->counted[$key] ?? ['left' => self::PER_ERROR, 'refilledAt' => $now, 'omitted' => 0];
        $bucket = [...$bucket, ...self::refill($bucket, self::PER_ERROR, $now)];
        $omitted = null;
        if ($overall['left'] === 0 || $bucket['left'] === 0) {
            ++$bucket['omitted'];
        } else {
            --$overall['left'];
            --$bucket['left'];
            $omitted = $bucket['omitted'];
            $bucket['omitted'] = 0;
        }
        $this->overall = $overall;
        // Set again, which makes it the latest seen.
        unset($this->counted[$key]);
        $this->counted[$key] = $bucket;
        if (count($this->counted) > self::MAX_COUNTED) {
            unset($this->counted[array_key_first($this->counted)]);
        }

        return $omitted;
    }

    /**
     * @param array{left: int, refilledAt: int, omitted?: int} $bucket
     *
     * @return array{left: int, refilledAt: int}
     */
    private static function refill(array $bucket, int $most, int $now): array
    {
        if ($now < $bucket['refilledAt']) {
            // A clock set back starts the minute again rather than stopping the
            // refill until it catches up.
            return ['left' => $bucket['left'], 'refilledAt' => $now];
        }
        $minutes = intdiv($now - $bucket['refilledAt'], 60);

        return [
            'left' => min($most, $bucket['left'] + $minutes),
            'refilledAt' => $bucket['refilledAt'] + $minutes * 60,
        ];
    }
}

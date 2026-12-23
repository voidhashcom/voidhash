<?php

namespace Voidhash\Internal;

/**
 * What an `$error` event says of a throwable. The arguments of its calls are
 * the app's data and are never read.
 *
 * @internal
 */
final class ErrorReport
{
    private const MAX_FRAMES = 100;
    private const MAX_CAUSE_FRAMES = 20;
    private const MAX_CAUSES = 3;

    /**
     * @return array<string, mixed>
     */
    public static function properties(\Throwable $error): array
    {
        $causes = [];
        for ($cause = $error->getPrevious(); $cause !== null && count($causes) < self::MAX_CAUSES; $cause = $cause->getPrevious()) {
            $causes[] = self::describe($cause, self::MAX_CAUSE_FRAMES);
        }
        $described = self::describe($error, self::MAX_FRAMES);

        return [
            '$error_type' => $described['type'],
            '$error_message' => $described['message'],
            '$error_mechanism' => 'reported',
            '$error_stack' => $described['stack'],
            ...($causes !== [] ? ['$error_causes' => $causes] : []),
        ];
    }

    /** What makes two errors the same to {@see ErrorLimiter}: the class and where it was thrown. */
    public static function limitKey(\Throwable $error): string
    {
        return get_class($error) . "\n" . $error->getFile() . ':' . $error->getLine();
    }

    /**
     * @return array{type: string, message: string, stack: list<array<string, mixed>>}
     */
    private static function describe(\Throwable $error, int $limit): array
    {
        // PHP keeps in each call where it was made from, which is in the call
        // around it: the place of the throw belongs to the innermost one.
        $file = $error->getFile();
        $line = $error->getLine();
        $stack = [];
        foreach ([...$error->getTrace(), []] as $call) {
            if (count($stack) === $limit) {
                break;
            }
            $stack[] = array_filter([
                'module' => $call['class'] ?? null,
                'function' => $call['function'] ?? '{main}',
                'file' => $file,
                'line' => $line,
                'inApp' => $file === null ? false : !str_contains(str_replace('\\', '/', $file), '/vendor/'),
            ], static fn (mixed $value): bool => $value !== null);
            // A call PHP itself makes, as of a callback, has no place.
            $file = $call['file'] ?? null;
            $line = $call['line'] ?? null;
        }

        return [
            // An anonymous class is named with the path of its file after a null byte.
            'type' => explode("\0", get_class($error), 2)[0],
            'message' => mb_scrub(substr($error->getMessage(), 0, 4_000), 'UTF-8'),
            'stack' => $stack,
        ];
    }
}

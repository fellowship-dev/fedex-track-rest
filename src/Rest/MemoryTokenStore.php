<?php

namespace EonFoundry\FedEx\Rest;

/**
 * Shares tokens between all requests of one PHP process.
 */
final class MemoryTokenStore implements TokenStore
{
    /** @var array<string, array{0: string, 1: int}> */
    private static $tokens = [];

    public function get(string $key): ?string
    {
        if (!isset(self::$tokens[$key]) || self::$tokens[$key][1] <= time()) {
            return null;
        }

        return self::$tokens[$key][0];
    }

    public function set(
        string $key,
        #[\SensitiveParameter]
        string $token,
        int $seconds
    ): void {
        self::$tokens[$key] = [$token, time() + $seconds];
    }

    public function delete(string $key): void
    {
        unset(self::$tokens[$key]);
    }
}

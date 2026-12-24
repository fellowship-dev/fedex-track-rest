<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\Rest\TokenStore;

final class ArrayTokenStore implements TokenStore
{
    /** @var array<string, string> */
    public $tokens = [];

    /** @var int[] */
    public $seconds = [];

    public function get(string $key): ?string
    {
        return $this->tokens[$key] ?? null;
    }

    public function set(string $key, string $token, int $seconds): void
    {
        $this->tokens[$key] = $token;
        $this->seconds[] = $seconds;
    }

    public function delete(string $key): void
    {
        unset($this->tokens[$key]);
    }
}

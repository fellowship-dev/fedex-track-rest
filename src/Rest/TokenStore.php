<?php

namespace EonFoundry\FedEx\Rest;

/**
 * Keeps OAuth tokens. Implement it on your cache to share a token between processes.
 *
 * A token gives access to the FedEx account until it expires: use a private store.
 */
interface TokenStore
{
    public function get(string $key): ?string;

    /**
     * @param int $seconds how long the token may be used
     */
    public function set(string $key, string $token, int $seconds): void;

    public function delete(string $key): void;
}

<?php

namespace EonFoundry\FedEx\Rest;

use EonFoundry\FedEx\Exception\TransportException;

/**
 * Sends one POST request. Implement it to use your own HTTP client.
 *
 * Headers and body can contain credentials: do not log them.
 */
interface Transport
{
    /**
     * @param array<string, string> $headers
     *
     * @throws TransportException if no answer arrives. An HTTP error status is an answer.
     */
    public function post(string $url, array $headers, string $body): Response;
}

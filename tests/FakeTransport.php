<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\Rest\Response;
use EonFoundry\FedEx\Rest\Transport;

/**
 * Answers from a prepared list and keeps what was sent. No network.
 */
final class FakeTransport implements Transport
{
    /** @var array[] */
    public $sent = [];

    /** @var Response[] */
    private $answers;

    public function __construct(Response ...$answers)
    {
        $this->answers = $answers;
    }

    public function post(string $url, array $headers, string $body): Response
    {
        $this->sent[] = ['url' => $url, 'headers' => $headers, 'body' => $body];
        if ($this->answers === []) {
            throw new \LogicException('Unexpected request to ' . $url);
        }

        return array_shift($this->answers);
    }
}

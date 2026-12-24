<?php

namespace EonFoundry\FedEx\Rest;

use EonFoundry\FedEx\Exception\TransportException;

final class CurlTransport implements Transport
{
    /** @var int */
    private $connectTimeout;

    /** @var int */
    private $timeout;

    /**
     * @param int $connectTimeout seconds
     * @param int $timeout        seconds for the whole request
     */
    public function __construct(int $connectTimeout = 10, int $timeout = 30)
    {
        $this->connectTimeout = $connectTimeout;
        $this->timeout = $timeout;
    }

    public function post(
        string $url,
        #[\SensitiveParameter]
        array $headers,
        #[\SensitiveParameter]
        string $body
    ): Response {
        $lines = [];
        foreach ($headers as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_ENCODING => '',
        ]);
        $answer = curl_exec($curl);
        if (!is_string($answer)) {
            throw new TransportException('No answer from FedEx: ' . curl_error($curl), curl_errno($curl));
        }

        return new Response((int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $answer);
    }
}

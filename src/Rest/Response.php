<?php

namespace EonFoundry\FedEx\Rest;

final class Response
{
    /** @var int */
    private $status;

    /** @var string */
    private $body;

    public function __construct(int $status, string $body)
    {
        $this->status = $status;
        $this->body = $body;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function body(): string
    {
        return $this->body;
    }

    public function isSuccess(): bool
    {
        return $this->status >= 200 && $this->status < 300;
    }

    /**
     * The decoded JSON object, or an empty array if the body is not one.
     */
    public function data(): array
    {
        $data = json_decode($this->body, true, 512, JSON_BIGINT_AS_STRING);

        return is_array($data) ? $data : [];
    }
}

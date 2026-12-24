<?php

namespace EonFoundry\FedEx\TrackService;

use EonFoundry\FedEx\Exception\UnsupportedRequestException;

/**
 * Stands in for the \SoapClient that Request::getSoapClient() used to return.
 * It offers the calls that code around the old library makes: switching to production
 * and reading the last request and answer.
 */
final class RestConnection
{
    const OLD_HOSTS = [
        'ws.fedex.com' => Request::PRODUCTION_URL,
        'gateway.fedex.com' => Request::PRODUCTION_URL,
        'wsbeta.fedex.com' => Request::TESTING_URL,
        'gatewaybeta.fedex.com' => Request::TESTING_URL,
    ];

    /** @var string */
    private $location = Request::TESTING_URL;

    /** @var string|null */
    private $lastRequest;

    /** @var string|null */
    private $lastResponse;

    /**
     * The addresses of the old SOAP service are translated to their REST counterpart.
     *
     * @param string|null $location null goes back to the default, the sandbox
     * @return string the previous location
     */
    public function __setLocation($location = null)
    {
        $previous = $this->location;
        $location = $location === null ? Request::TESTING_URL : (string) $location;
        $host = strtolower((string) parse_url($location, PHP_URL_HOST));
        if (isset(self::OLD_HOSTS[$host])) {
            $location = self::OLD_HOSTS[$host];
        }
        if ($host === '' || stripos($location, 'https://') !== 0) {
            throw new UnsupportedRequestException('The location must be an https address');
        }
        $this->location = rtrim($location, '/');

        return $previous;
    }

    /**
     * @return string|null the JSON body, without credentials
     */
    public function __getLastRequest()
    {
        return $this->lastRequest;
    }

    /**
     * @return string|null the JSON answer of FedEx
     */
    public function __getLastResponse()
    {
        return $this->lastResponse;
    }

    /**
     * @internal
     */
    public function location(): string
    {
        return $this->location;
    }

    /**
     * @internal
     */
    public function remember(string $request, ?string $response): void
    {
        $this->lastRequest = $request;
        $this->lastResponse = $response;
    }
}

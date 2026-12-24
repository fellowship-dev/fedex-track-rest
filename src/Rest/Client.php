<?php

namespace EonFoundry\FedEx\Rest;

use EonFoundry\FedEx\Exception\TransportException;

/**
 * Calls the FedEx REST API with an OAuth token.
 *
 * @internal
 */
final class Client
{
    /** Seconds a token is dropped before FedEx lets it expire. */
    const EXPIRY_MARGIN = 60;

    /** @var Transport */
    private $transport;

    /** @var TokenStore */
    private $tokens;

    public function __construct(Transport $transport, TokenStore $tokens)
    {
        $this->transport = $transport;
        $this->tokens = $tokens;
    }

    /**
     * Returns the answer of FedEx, also when it is an error in the documented format.
     *
     * @param array<string, string> $headers
     */
    public function post(
        string $baseUrl,
        string $path,
        #[\SensitiveParameter]
        string $key,
        #[\SensitiveParameter]
        string $secret,
        array $headers,
        string $body
    ): Response {
        $id = 'fedex-track-rest-' . hash('sha256', $baseUrl . "\n" . $key . "\n" . $secret);
        $token = $this->tokens->get($id);
        $stored = $token !== null;

        while (true) {
            if ($token === null) {
                $answer = $this->requestToken($baseUrl, $key, $secret);
                if (!$answer->isSuccess()) {
                    return $this->checked($answer, '/oauth/token');
                }
                $token = $this->keepToken($id, $answer);
            }

            $answer = $this->transport->post(
                $baseUrl . $path,
                $headers + [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                $body
            );
            if ($answer->status() !== 401) {
                return $this->checked($answer, $path);
            }

            // Tokens can be withdrawn before they expire. Ask for a new one, once.
            $this->tokens->delete($id);
            if (!$stored) {
                return $this->checked($answer, $path);
            }
            $stored = false;
            $token = null;
        }
    }

    private function requestToken(
        string $baseUrl,
        #[\SensitiveParameter]
        string $key,
        #[\SensitiveParameter]
        string $secret
    ): Response {
        $form = http_build_query([
            'grant_type' => 'client_credentials',
            'client_id' => $key,
            'client_secret' => $secret,
        ], '', '&');

        return $this->transport->post(
            $baseUrl . '/oauth/token',
            ['Content-Type' => 'application/x-www-form-urlencoded', 'Accept' => 'application/json'],
            $form
        );
    }

    private function keepToken(string $id, Response $answer): string
    {
        $data = $answer->data();
        if (!isset($data['access_token']) || !is_string($data['access_token']) || $data['access_token'] === '') {
            throw new TransportException('FedEx answered /oauth/token without an access token');
        }
        $seconds = (isset($data['expires_in']) ? (int) $data['expires_in'] : 0) - self::EXPIRY_MARGIN;
        if ($seconds > 0) {
            $this->tokens->set($id, $data['access_token'], $seconds);
        }

        return $data['access_token'];
    }

    /**
     * Lets answers through that the caller can read: a success or a list of errors.
     */
    private function checked(Response $answer, string $path): Response
    {
        $data = $answer->data();
        if (empty($data['errors']) && (!$answer->isSuccess() || $data === [])) {
            throw new TransportException(
                'Unexpected answer from FedEx: HTTP ' . $answer->status() . ' for ' . $path,
                $answer->status()
            );
        }

        return $answer;
    }
}

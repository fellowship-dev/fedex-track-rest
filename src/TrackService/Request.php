<?php

namespace EonFoundry\FedEx\TrackService;

use EonFoundry\FedEx\Exception\FedExException;
use EonFoundry\FedEx\Exception\UnsupportedRequestException;
use EonFoundry\FedEx\Rest\Client;
use EonFoundry\FedEx\Rest\CurlTransport;
use EonFoundry\FedEx\Rest\MemoryTokenStore;
use EonFoundry\FedEx\Rest\ReplyMapper;
use EonFoundry\FedEx\Rest\RequestMapper;
use EonFoundry\FedEx\Rest\TokenStore;
use EonFoundry\FedEx\Rest\Transport;

/**
 * Sends a TrackRequest to the FedEx Track API (REST) and returns the reply in the
 * shape of FedEx\TrackService\Request from jeremy-dunn/php-fedex-api-wrapper.
 */
class Request
{
    const PRODUCTION_URL = 'https://apis.fedex.com';
    const TESTING_URL = 'https://apis-sandbox.fedex.com';

    /** @var Client */
    private $client;

    /** @var RestConnection */
    private $connection;

    public function __construct(?Transport $transport = null, ?TokenStore $tokens = null)
    {
        $this->client = new Client($transport ?? new CurlTransport(), $tokens ?? new MemoryTokenStore());
        $this->connection = new RestConnection();
    }

    /**
     * Kept for code that calls getSoapClient()->__setLocation() or ->__getLastResponse().
     */
    public function getSoapClient(): RestConnection
    {
        return $this->connection;
    }

    /**
     * UserCredential->Key takes the API key of the FedEx developer project,
     * UserCredential->Password its secret key.
     *
     * Errors FedEx reports are in the reply, as before: see HighestSeverity and Notifications.
     *
     * @param bool $returnStdClass return plain objects, as \SoapClient did
     * @return ComplexType\TrackReply|\stdClass
     *
     * @throws FedExException if FedEx cannot be reached or the request is not supported
     */
    public function getTrackReply(ComplexType\TrackRequest $trackRequest, $returnStdClass = false)
    {
        $credential = $trackRequest->WebAuthenticationDetail->UserCredential;
        if ((string) $credential->Key === '' || (string) $credential->Password === '') {
            throw new FedExException('UserCredential needs a Key and a Password');
        }

        $body = RequestMapper::body($trackRequest);
        $this->connection->remember($body, null);
        $response = $this->client->post(
            $this->connection->location(),
            '/track/v1/trackingnumbers',
            (string) $credential->Key,
            (string) $credential->Password,
            RequestMapper::headers($trackRequest),
            $body
        );
        $this->connection->remember($body, $response->body());

        $reply = ReplyMapper::reply($response, RequestMapper::trackingNumbers($trackRequest), [
            'TransactionDetail' => [
                'CustomerTransactionId' => $trackRequest->TransactionDetail->CustomerTransactionId,
            ],
            'Version' => [
                'ServiceId' => 'trck',
                'Major' => (int) ($trackRequest->Version->Major ?? 20),
                'Intermediate' => (int) ($trackRequest->Version->Intermediate ?? 0),
                'Minor' => (int) ($trackRequest->Version->Minor ?? 0),
            ],
        ], RequestMapper::uniqueIds($trackRequest));
        if ($returnStdClass) {
            return $reply;
        }

        $trackReply = new ComplexType\TrackReply();
        $trackReply->populateFromStdClass($reply);

        return $trackReply;
    }

    /**
     * @param mixed $request
     */
    public function getGetTrackingDocumentsReply($request, $returnStdClass = false)
    {
        throw new UnsupportedRequestException('Tracking documents are not supported by this package');
    }

    /**
     * @param mixed $request
     */
    public function getSendNotificationsReply($request, $returnStdClass = false)
    {
        throw new UnsupportedRequestException('Email notifications are not supported by this package');
    }
}

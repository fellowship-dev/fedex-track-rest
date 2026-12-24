<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\Exception\FedExException;
use EonFoundry\FedEx\Exception\TransportException;
use EonFoundry\FedEx\Exception\UnsupportedRequestException;
use EonFoundry\FedEx\Rest\MemoryTokenStore;
use EonFoundry\FedEx\Rest\Response;
use EonFoundry\FedEx\TrackService\Request;
use EonFoundry\FedEx\TrackService\SimpleType\TrackIdentifierType;

final class RequestTest extends TestCase
{
    public function testAsksForATokenAndThenTracks(): void
    {
        $transport = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
        $tokens = new ArrayTokenStore();
        (new Request($transport, $tokens))->getTrackReply(self::trackRequest(123456789012));

        self::assertCount(2, $transport->sent);
        list($oauth, $track) = $transport->sent;

        self::assertSame('https://apis-sandbox.fedex.com/oauth/token', $oauth['url']);
        self::assertSame('application/x-www-form-urlencoded', $oauth['headers']['Content-Type']);
        parse_str($oauth['body'], $form);
        self::assertSame(
            ['grant_type' => 'client_credentials', 'client_id' => self::KEY, 'client_secret' => self::SECRET],
            $form
        );

        self::assertSame('https://apis-sandbox.fedex.com/track/v1/trackingnumbers', $track['url']);
        self::assertSame('Bearer ' . self::json('oauth-200')['access_token'], $track['headers']['Authorization']);
        self::assertSame('en_US', $track['headers']['X-locale']);
        self::assertArrayNotHasKey('x-customer-transaction-id', $track['headers']);
        // The request body of the FedEx API collection, with another number.
        self::assertSame(
            [
                'includeDetailedScans' => true,
                'trackingInfo' => [['trackingNumberInfo' => ['trackingNumber' => '123456789012']]],
            ],
            json_decode($track['body'], true)
        );
        self::assertSame([3540], $tokens->seconds);
    }

    public function testOptionalFields(): void
    {
        $request = self::trackRequest('123456789012');
        $request->ProcessingOptions = null;
        $request->TransactionDetail->CustomerTransactionId = "order 1\r\nX-Evil: 1";
        $request->TransactionDetail->Localization->LanguageCode = 'ES';
        $request->TransactionDetail->Localization->LocaleCode = 'mx';
        $selection = $request->SelectionDetails[0];
        $selection->CarrierCode = 'FDXE';
        $selection->ShipDateRangeBegin = '2020-03-29';
        $selection->ShipDateRangeEnd = '2020-04-01';
        $selection->TrackingNumberUniqueIdentifier = '245822~123456789012~FDEG';

        $transport = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
        (new Request($transport, new ArrayTokenStore()))->getTrackReply($request);
        $track = $transport->sent[1];

        self::assertSame('es_MX', $track['headers']['X-locale']);
        self::assertSame('order 1 X-Evil: 1', $track['headers']['x-customer-transaction-id']);
        self::assertSame(
            [
                'includeDetailedScans' => false,
                'trackingInfo' => [[
                    'shipDateBegin' => '2020-03-29',
                    'shipDateEnd' => '2020-04-01',
                    'trackingNumberInfo' => [
                        'trackingNumber' => '123456789012',
                        'carrierCode' => 'FDXE',
                        'trackingNumberUniqueId' => '245822~123456789012~FDEG',
                    ],
                ]],
            ],
            json_decode($track['body'], true)
        );
    }

    public function testLanguageWithoutCountry(): void
    {
        $request = self::trackRequest('123456789012');
        $request->ClientDetail->Localization->LanguageCode = 'EN';
        $transport = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
        (new Request($transport, new ArrayTokenStore()))->getTrackReply($request);

        self::assertSame('en_US', $transport->sent[1]['headers']['X-locale']);
    }

    public function testTokenIsReused(): void
    {
        $transport = new FakeTransport(
            self::answer('oauth-200'),
            self::answer('track-200'),
            self::answer('track-200')
        );
        $tokens = new ArrayTokenStore();
        (new Request($transport, $tokens))->getTrackReply(self::trackRequest('123456789012'));
        (new Request($transport, $tokens))->getTrackReply(self::trackRequest('123456789012'));

        self::assertCount(3, $transport->sent);
    }

    public function testExpiredTokenIsReplacedOnce(): void
    {
        $tokens = new ArrayTokenStore();
        $first = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
        (new Request($first, $tokens))->getTrackReply(self::trackRequest('123456789012'));

        $second = new FakeTransport(
            self::answer('track-401'),
            self::answer('oauth-200'),
            self::answer('track-200')
        );
        $reply = (new Request($second, $tokens))->getTrackReply(self::trackRequest('123456789012'));
        self::assertCount(3, $second->sent);
        self::assertNotNull($reply->CompletedTrackDetails);

        $third = new FakeTransport(
            self::answer('track-401'),
            self::answer('oauth-200'),
            self::answer('track-401')
        );
        $reply = (new Request($third, $tokens))->getTrackReply(self::trackRequest('123456789012'));
        self::assertSame('NOT.AUTHORIZED.ERROR', $reply->Notifications[0]->Code);
        self::assertSame([], $tokens->tokens);
    }

    public function testWrongCredentialsAreInTheReply(): void
    {
        $transport = new FakeTransport(self::answer('oauth-401'));
        $reply = (new Request($transport, new ArrayTokenStore()))->getTrackReply(self::trackRequest('123456789012'));

        self::assertSame('ERROR', $reply->HighestSeverity);
        self::assertSame('NOT.AUTHORIZED.ERROR', $reply->Notifications[0]->Code);
    }

    public function testMemoryTokenStore(): void
    {
        $store = new MemoryTokenStore();
        $store->set('a', 'token', 60);
        $store->set('b', 'token', 0);

        self::assertSame('token', (new MemoryTokenStore())->get('a'));
        self::assertNull($store->get('b'));
        $store->delete('a');
        self::assertNull($store->get('a'));
    }

    public function testProductionTheOldWay(): void
    {
        $locations = [
            Request::PRODUCTION_URL => 'https://apis.fedex.com/oauth/token',
            'https://ws.fedex.com:443/web-services/track' => 'https://apis.fedex.com/oauth/token',
            'https://wsbeta.fedex.com:443/web-services/track' => 'https://apis-sandbox.fedex.com/oauth/token',
        ];
        foreach ($locations as $location => $expected) {
            $transport = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
            $request = new Request($transport, new ArrayTokenStore());
            self::assertSame(Request::TESTING_URL, $request->getSoapClient()->__setLocation($location));
            $request->getTrackReply(self::trackRequest('123456789012'));
            self::assertSame($expected, $transport->sent[0]['url']);
        }
    }

    public function testCredentialsAreNotSentWithoutTls(): void
    {
        $this->expectException(UnsupportedRequestException::class);
        (new Request(new FakeTransport()))->getSoapClient()->__setLocation('http://apis.fedex.com');
    }

    public function testLastRequestAndResponseHoldNoSecrets(): void
    {
        $transport = new FakeTransport(self::answer('oauth-200'), self::answer('track-200'));
        $request = new Request($transport, new ArrayTokenStore());
        $request->getTrackReply(self::trackRequest('123456789012'));

        $client = $request->getSoapClient();
        self::assertStringContainsString('completeTrackResults', (string) $client->__getLastResponse());
        foreach ([$client->__getLastRequest(), $client->__getLastResponse()] as $text) {
            self::assertStringNotContainsString(self::KEY, (string) $text);
            self::assertStringNotContainsString(self::SECRET, (string) $text);
            self::assertStringNotContainsString(self::json('oauth-200')['access_token'], (string) $text);
        }
    }

    public function testExceptionHoldsNoSecrets(): void
    {
        $transport = new FakeTransport(new Response(200, '{"access_token":"","note":"' . self::SECRET . '"}'));
        try {
            (new Request($transport, new ArrayTokenStore()))->getTrackReply(self::trackRequest('123456789012'));
            self::fail('No exception');
        } catch (TransportException $exception) {
            self::assertStringNotContainsString(self::SECRET, $exception->getMessage());
            self::assertStringNotContainsString(self::KEY, $exception->getMessage());
        }
    }

    public function testDumpOfTheRequestHoldsNoSecrets(): void
    {
        $dump = print_r(self::trackRequest('123456789012'), true);

        self::assertStringContainsString('123456789012', $dump);
        self::assertStringNotContainsString(self::KEY, $dump);
        self::assertStringNotContainsString(self::SECRET, $dump);
    }

    public function testUnsupportedRequestsAreNotSent(): void
    {
        $reference = self::trackRequest('PO-1');
        $reference->SelectionDetails[0]->PackageIdentifier->Type = TrackIdentifierType::_PURCHASE_ORDER;
        $integrator = self::trackRequest('123456789012');
        $integrator->WebAuthenticationDetail->ParentCredential->Key = 'parent';

        foreach ([$reference, $integrator] as $trackRequest) {
            $transport = new FakeTransport();
            try {
                (new Request($transport, new ArrayTokenStore()))->getTrackReply($trackRequest);
                self::fail('No exception');
            } catch (UnsupportedRequestException $exception) {
                self::assertSame([], $transport->sent);
            }
        }
    }

    public function testMissingCredentials(): void
    {
        $request = self::trackRequest('123456789012');
        $request->WebAuthenticationDetail->UserCredential->Password = '';

        $this->expectException(FedExException::class);
        (new Request(new FakeTransport(), new ArrayTokenStore()))->getTrackReply($request);
    }
}

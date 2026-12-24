<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\Exception\TransportException;
use EonFoundry\FedEx\Rest\Response;
use EonFoundry\FedEx\TrackService\ComplexType;
use EonFoundry\FedEx\TrackService\Request;

final class ReplyTest extends TestCase
{
    /**
     * @return ComplexType\TrackReply|\stdClass
     */
    private static function reply(Response $answer, array $numbers = ['123456789012'], bool $plain = false)
    {
        $request = new Request(new FakeTransport(self::answer('oauth-200'), $answer), new ArrayTokenStore());

        return $request->getTrackReply(self::trackRequest(...$numbers), $plain);
    }

    public function testDocumentedAnswerAsObjects(): void
    {
        $reply = self::reply(self::answer('track-200'));

        self::assertInstanceOf(ComplexType\TrackReply::class, $reply);
        self::assertSame('AnyCo_order123456789', $reply->TransactionDetail->CustomerTransactionId);
        self::assertSame(20, $reply->Version->Major);
        self::assertCount(1, $reply->CompletedTrackDetails);
        self::assertSame('SUCCESS', $reply->CompletedTrackDetails[0]->HighestSeverity);
        self::assertFalse($reply->CompletedTrackDetails[0]->DuplicateWaybill);
        self::assertSame(1, $reply->CompletedTrackDetails[0]->TrackDetailsCount);

        $detail = $reply->CompletedTrackDetails[0]->TrackDetails[0];
        self::assertInstanceOf(ComplexType\TrackDetail::class, $detail);
        self::assertSame('128667043726', $detail->TrackingNumber);
        self::assertSame('245822~123456789012~FDEG', $detail->TrackingNumberUniqueIdentifier);
        self::assertSame('FDXE', $detail->CarrierCode);
        self::assertSame('FEDEX_FREIGHT_ECONOMY', $detail->Service->Type);
        self::assertSame('No scheduled delivery date available at this time.', $detail->ServiceCommitMessage);
        self::assertSame('LB', $detail->PackageWeight->Units);
        self::assertSame('22222.0', $detail->PackageWeight->Value);
        self::assertSame(100, $detail->PackageDimensions->Length);
        self::assertSame(45, $detail->PackageSequenceNumber);
        self::assertSame(1, $detail->PackageCount);
        self::assertSame(100, $detail->PackageContentPieceCount);
        self::assertSame(3333, $detail->ShipmentContentPieceCount);
        self::assertSame(['wire hangers', 'buttons'], $detail->PackageContents);
        self::assertSame('685.7', $detail->DistanceToDestination->Value);
        self::assertSame('SHIPPER_REFERENCE', $detail->OtherIdentifiers[0]->PackageIdentifier->Type);
        self::assertSame('ASJFGVAS', $detail->OtherIdentifiers[0]->PackageIdentifier->Value);
        self::assertSame('Sammy Smith', $detail->ReturnDetail->AuthorizationName);
        self::assertSame('SEA', $detail->OriginStationId);
        self::assertSame('SEATTLE', $detail->ShipperAddress->City);
        self::assertFalse($detail->DestinationAddress->Residential);
        self::assertSame(['1043 North Easy Street', 'Suite 999'], $detail->DestinationAddress->StreetLines);
        self::assertSame('FEDEX_SHIPSITE', $detail->DestinationLocationType);
        self::assertSame(['ON_DELIVERY', 'ON_EXCEPTION'], $detail->NotificationEventsAvailable);
        self::assertSame(35, $detail->PieceCountVerificationDetails[0]->Count);
        self::assertSame(10, $detail->SplitShipmentParts[0]->PieceCount);
        self::assertSame(13, $detail->ShipmentContents[0]->ReceivedQuantity);
        self::assertSame(
            '2021-10-01T08:00:00',
            $detail->SpecialInstructions[0]->RequestedAppointmentTime->WindowDetails[0]->Window->Begins
        );
        // @phpstan-ignore-next-line (null when FedEx sends no value)
        self::assertNull($detail->PossessionStatus);
    }

    public function testStatusAndDelivery(): void
    {
        $detail = self::reply(self::answer('track-200'))->CompletedTrackDetails[0]->TrackDetails[0];

        self::assertSame('PU', $detail->StatusDetail->Code);
        self::assertSame('Picked up', $detail->StatusDetail->Description);
        self::assertSame('SEATTLE', $detail->StatusDetail->Location->City);
        self::assertSame('2018-02-02T12:01:00-07:00', $detail->StatusDetail->CreationTime);
        self::assertSame('15', $detail->StatusDetail->AncillaryDetails[0]->Reason);
        self::assertSame('SNOW', $detail->StatusDetail->DelayDetail->SubDelayType);

        self::assertSame('ACTUAL_DELIVERY', $detail->DatesOrTimes[0]->Type);
        self::assertSame('2007-09-27T00:00:00', $detail->DatesOrTimes[0]->DateOrTimestamp);
        self::assertSame('Reciever', $detail->DeliverySignatureName);
        self::assertSame(0, $detail->DeliveryAttempts);
        self::assertSame('APARTMENT_OFFICE', $detail->DeliveryLocationType);
        self::assertSame('COURIER', $detail->OfficeOrderDeliveryMethod);
        self::assertSame('WA', $detail->ActualDeliveryAddress->StateOrProvinceCode);
    }

    public function testEvents(): void
    {
        $events = self::reply(self::answer('track-200'))->CompletedTrackDetails[0]->TrackDetails[0]->Events;

        self::assertCount(1, $events);
        self::assertSame('2018-02-02T12:01:00-07:00', $events[0]->Timestamp);
        self::assertSame('PU', $events[0]->EventType);
        self::assertSame('Picked Up', $events[0]->EventDescription);
        self::assertSame('A25', $events[0]->StatusExceptionCode);
        self::assertSame('Package available for clearance', $events[0]->StatusExceptionDescription);
        self::assertSame('SEATTLE', $events[0]->Address->City);
        self::assertSame('SEA', $events[0]->StationId);
        self::assertSame('CUSTOMS_BROKER', $events[0]->ArrivalLocation);
    }

    public function testErrorOfOneParcelIsInItsDetail(): void
    {
        $reply = self::reply(self::answer('track-200'));
        $notification = $reply->CompletedTrackDetails[0]->TrackDetails[0]->Notification;

        self::assertSame('ERROR', $notification->Severity);
        self::assertSame('TRACKING.TRACKINGNUMBER.EMPTY', $notification->Code);
        self::assertSame('Please provide tracking number.', $notification->Message);
        self::assertSame('key', $notification->MessageParameters[0]->Id);
    }

    public function testAlertBecomesNotification(): void
    {
        $reply = self::reply(self::answer('track-200'));

        self::assertSame('WARNING', $reply->HighestSeverity);
        self::assertSame('TRACKING.DATA.NOTFOUND', $reply->Notifications[0]->Code);
        self::assertSame('Tracking data unavailable', $reply->Notifications[0]->Message);
    }

    public function testAlertInTheFormatOfTheSchema(): void
    {
        $answer = self::json('track-200');
        $answer['output']['alerts'] = [['code' => 'SOME.CODE', 'alertType' => 'NOTE', 'message' => 'Some message']];
        $reply = self::reply(new Response(200, (string) json_encode($answer)));

        self::assertSame('NOTE', $reply->HighestSeverity);
        self::assertSame('SOME.CODE', $reply->Notifications[0]->Code);
    }

    public function testPlainObjectsHaveTheShapeOfSoapClient(): void
    {
        $reply = self::reply(self::answer('track-200'), ['123456789012'], true);

        self::assertInstanceOf(\stdClass::class, $reply);
        // \SoapClient returns a list with one entry as that entry.
        $detail = $reply->CompletedTrackDetails->TrackDetails;
        self::assertSame('PU', $detail->StatusDetail->Code);
        self::assertSame('PU', $detail->Events->EventType);
        self::assertSame('ACTUAL_DELIVERY', $detail->DatesOrTimes->Type);
        self::assertSame(['1043 North Easy Street', 'Suite 999'], $detail->ShipperAddress->StreetLines);
        // What FedEx did not send is not there.
        self::assertFalse(property_exists($detail, 'Charges'));
        self::assertFalse(property_exists($detail, 'PossessionStatus'));
        self::assertFalse(property_exists($detail, 'Shipper'));
    }

    public function testPlainObjectsOfTwoParcelsAreAList(): void
    {
        $reply = self::reply(self::parcels([['111111111111'], ['222222222222']]), ['111111111111', '222222222222'], true);

        self::assertCount(2, $reply->CompletedTrackDetails);
        self::assertSame('222222222222', $reply->CompletedTrackDetails[1]->TrackDetails->TrackingNumber);
    }

    public function testUnsentObjectsReadAsNull(): void
    {
        $detail = self::reply(self::parcels([['111111111111', ['latestStatusDetail' => null]]]), ['111111111111'])
            ->CompletedTrackDetails[0]->TrackDetails[0];

        self::assertNull($detail->StatusDetail->Code);
        self::assertNull($detail->StatusDetail->CreationTime);
        self::assertNull($detail->Charges);
        self::assertSame('SUCCESS', $detail->Notification->Severity);
    }

    public function testShipmentStillWithTheShipper(): void
    {
        $answer = self::parcels([['111111111111', ['shipmentDetails' => ['beforePossessionStatus' => true]]]]);
        $detail = self::reply($answer, ['111111111111'])->CompletedTrackDetails[0]->TrackDetails[0];

        self::assertSame('SHIPPER', $detail->PossessionStatus);
    }

    /**
     * Field names as in answers of the live service that others have published. The schema differs.
     */
    public function testFieldNamesOfRecordedAnswers(): void
    {
        $changes = [
            'additionalTrackingInfo' => ['packageIdentifiers' => [
                ['type' => 'PURCHASE_ORDER', 'values' => ['PO-1', 'PO-2'], 'carrierCode' => 'FDXE'],
            ]],
            'shipmentDetails' => ['possessionStatus' => false],
        ];
        $answer = self::parcels([
            ['111111111111', $changes],
            ['222222222222', ['shipmentDetails' => ['possessionStatus' => true]]],
        ]);
        $reply = self::reply($answer, ['111111111111', '222222222222']);
        $detail = $reply->CompletedTrackDetails[0]->TrackDetails[0];

        self::assertCount(2, $detail->OtherIdentifiers);
        self::assertSame('PURCHASE_ORDER', $detail->OtherIdentifiers[1]->PackageIdentifier->Type);
        self::assertSame('PO-2', $detail->OtherIdentifiers[1]->PackageIdentifier->Value);
        self::assertSame('FDXE', $detail->OtherIdentifiers[1]->CarrierCode);
        self::assertSame('SHIPPER', $detail->PossessionStatus);
        self::assertNull($reply->CompletedTrackDetails[1]->TrackDetails[0]->PossessionStatus);
    }

    public function testStatusTimeIsTheLatestScanInAnyOrder(): void
    {
        $answer = self::parcels([['111111111111', ['scanEvents' => [
            ['date' => '2026-03-01T09:00:00-06:00', 'eventType' => 'PU'],
            // Later, although the clock shows less.
            ['date' => '2026-03-01T08:30:00-08:00', 'eventType' => 'XX', 'derivedStatusCode' => 'PU'],
            ['date' => '2026-03-02T09:00:00-06:00', 'eventType' => 'AR', 'derivedStatusCode' => 'IT'],
        ]]]]);
        $detail = self::reply($answer, ['111111111111'])->CompletedTrackDetails[0]->TrackDetails[0];

        self::assertSame('2026-03-01T08:30:00-08:00', $detail->StatusDetail->CreationTime);
    }

    public function testUniqueIdentifierTellsParcelsWithOneNumberApart(): void
    {
        $info = ['trackingNumberInfo' => ['trackingNumberUniqueId' => 'first']];
        $other = ['trackingNumberInfo' => ['trackingNumberUniqueId' => 'second']];
        $answer = self::parcels([['111111111111', $info], ['111111111111', $other]]);
        $trackRequest = self::trackRequest('111111111111', '111111111111');
        $trackRequest->SelectionDetails[0]->TrackingNumberUniqueIdentifier = 'second';
        $trackRequest->SelectionDetails[1]->TrackingNumberUniqueIdentifier = 'first';
        $request = new Request(new FakeTransport(self::answer('oauth-200'), $answer), new ArrayTokenStore());
        $completed = $request->getTrackReply($trackRequest)->CompletedTrackDetails;

        self::assertCount(2, $completed);
        self::assertSame('second', $completed[0]->TrackDetails[0]->TrackingNumberUniqueIdentifier);
        self::assertSame('first', $completed[1]->TrackDetails[0]->TrackingNumberUniqueIdentifier);
    }

    public function testOnlyResultAnswersTheOnlyNumber(): void
    {
        $reply = self::reply(self::parcels([['999999999999']]), ['111111111111']);

        self::assertSame(['999999999999'], self::numbers($reply));
        self::assertSame('SUCCESS', $reply->CompletedTrackDetails[0]->TrackDetails[0]->Notification->Severity);
    }

    public function testResultWithoutDetailsIsAnError(): void
    {
        $body = '{"output":{"completeTrackResults":[{"trackingNumber":"111111111111","trackResults":[]}]}}';
        $reply = self::reply(new Response(200, $body), ['111111111111']);

        self::assertSame(['111111111111'], self::numbers($reply));
        self::assertSame('NO.RESULT', $reply->CompletedTrackDetails[0]->TrackDetails[0]->Notification->Code);
    }

    public function testErrorsInAnUnknownFormatAreNotASuccess(): void
    {
        $this->expectException(TransportException::class);
        self::reply(new Response(500, '{"errors":["Something went wrong"]}'));
    }

    public function testResultsFollowTheOrderOfTheRequest(): void
    {
        $answer = self::parcels([['333333333333'], ['111111111111'], ['222222222222']]);
        $reply = self::reply($answer, [111111111111, '2222 2222 2222', '333333333333']);

        self::assertSame(['111111111111', '222222222222', '333333333333'], self::numbers($reply));
        self::assertSame('SUCCESS', $reply->HighestSeverity);
    }

    public function testMissingResultKeepsItsPlace(): void
    {
        $answer = self::parcels([['333333333333'], ['111111111111']]);
        $reply = self::reply($answer, ['111111111111', '222222222222', '333333333333']);

        self::assertSame(['111111111111', '222222222222', '333333333333'], self::numbers($reply));
        $missing = $reply->CompletedTrackDetails[1]->TrackDetails[0];
        self::assertSame('ERROR', $missing->Notification->Severity);
        self::assertSame('NO.RESULT', $missing->Notification->Code);
        self::assertNull($missing->StatusDetail->Code);
    }

    public function testResultOfAnotherParcelNeverFillsAGap(): void
    {
        $answer = self::parcels([['111111111111'], ['999999999999']]);
        $reply = self::reply($answer, ['222222222222', '111111111111']);

        self::assertSame(['222222222222', '111111111111', '999999999999'], self::numbers($reply));
        self::assertSame('ERROR', $reply->CompletedTrackDetails[0]->TrackDetails[0]->Notification->Severity);
    }

    public function testDoorTagTakesTheParcelItBelongsTo(): void
    {
        $answer = self::parcels([['111111111111'], ['999999999999']]);
        $reply = self::reply($answer, ['DT123456789012', '111111111111']);

        self::assertSame(['999999999999', '111111111111'], self::numbers($reply));
    }

    public function testSameNumberTwice(): void
    {
        $reply = self::reply(self::parcels([['111111111111']]), ['111111111111', '111111111111']);

        self::assertSame(['111111111111', '111111111111'], self::numbers($reply));
    }

    public function testDuplicateWaybill(): void
    {
        $answer = self::json('track-200');
        $result = &$answer['output']['completeTrackResults'][0];
        $result['trackResults'][] = $result['trackResults'][0];
        unset($result);
        $reply = self::reply(new Response(200, (string) json_encode($answer)));

        self::assertTrue($reply->CompletedTrackDetails[0]->DuplicateWaybill);
        self::assertCount(2, $reply->CompletedTrackDetails[0]->TrackDetails);
    }

    public function testDocumentedErrorsAreInTheReply(): void
    {
        $expected = [
            'track-400' => ['ERROR', 'TRACKING.TRACKINGNUMBER.EMPTY'],
            'track-401' => ['ERROR', 'NOT.AUTHORIZED.ERROR'],
            'track-403' => ['ERROR', 'FORBIDDEN.ERROR'],
            'track-404' => ['ERROR', 'NOT.FOUND.ERROR'],
            'track-500' => ['FAILURE', 'INTERNAL.SERVER.ERROR'],
            'track-503' => ['FAILURE', 'SERVICE.UNAVAILABLE.ERROR'],
        ];
        foreach ($expected as $name => $error) {
            $reply = self::reply(self::answer($name));
            self::assertSame($error[0], $reply->HighestSeverity, $name);
            self::assertSame($error[1], $reply->Notifications[0]->Code, $name);
            self::assertNotEmpty($reply->Notifications[0]->Message, $name);
            self::assertNull($reply->CompletedTrackDetails, $name);
        }
    }

    public function testAnswerThatIsNotJsonThrows(): void
    {
        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('HTTP 502');
        self::reply(new Response(502, '<html>Bad gateway</html>'));
    }

    public function testSuccessWithoutResultsThrows(): void
    {
        $this->expectException(TransportException::class);
        self::reply(new Response(200, '{"transactionId":"1","output":{}}'));
    }

    private static function numbers(ComplexType\TrackReply $reply): array
    {
        $numbers = [];
        foreach ($reply->CompletedTrackDetails as $completed) {
            $numbers[] = $completed->TrackDetails[0]->TrackingNumber;
        }

        return $numbers;
    }
}

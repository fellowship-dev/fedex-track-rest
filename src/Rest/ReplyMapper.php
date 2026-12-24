<?php

namespace EonFoundry\FedEx\Rest;

use EonFoundry\FedEx\Exception\TransportException;

/**
 * Turns an answer of the Track API into the reply \SoapClient returned for TrackService v20:
 * missing values are left out, and a list with one entry is that entry itself.
 *
 * @internal
 */
final class ReplyMapper
{
    /** From harmless to severe. */
    const SEVERITIES = ['SUCCESS', 'NOTE', 'WARNING', 'ERROR', 'FAILURE'];

    /**
     * @param string[] $requested tracking numbers in the order of the request
     * @param array    $echo      TransactionDetail and Version of the request
     * @param string[] $uniqueIds unique identifiers in the order of the request, '' where there is none
     */
    public static function reply(
        Response $response,
        array $requested,
        array $echo,
        array $uniqueIds = []
    ): \stdClass {
        $data = $response->data();
        $failed = !empty($data['errors']);
        if ($failed) {
            $severity = $response->status() >= 500 ? 'FAILURE' : 'ERROR';
            $notifications = [];
            foreach (self::rows($data['errors']) as $error) {
                $notifications[] = self::problem($severity, $error);
            }
            if ($notifications === []) {
                throw new TransportException('FedEx answered with errors in an unknown format', $response->status());
            }
        } else {
            $notifications = self::alerts(self::at($data, 'output', 'alerts'));
        }

        $details = [];
        if (!$failed) {
            $results = self::rows(self::at($data, 'output', 'completeTrackResults'));
            if ($results === [] && $notifications === []) {
                throw new TransportException('FedEx answered without tracking results');
            }
            foreach (self::inOrder($results, $requested, $uniqueIds) as $result) {
                $details[] = self::completedTrackDetail($result);
            }
        }
        $notifications = $notifications ?: [self::success()];

        if (isset($data['customerTransactionId'])) {
            $echo['TransactionDetail']['CustomerTransactionId'] = $data['customerTransactionId'];
        }

        return self::toObject(self::clean([
            'HighestSeverity' => self::highest($notifications),
            'Notifications' => $notifications,
            'TransactionDetail' => $echo['TransactionDetail'] ?? null,
            'Version' => $echo['Version'] ?? null,
            'CompletedTrackDetails' => $details,
        ]));
    }

    /**
     * Callers read CompletedTrackDetails by position. FedEx does not document the order of its
     * results, so they are put in the order of the request, with an error where one is missing.
     */
    private static function inOrder(array $results, array $requested, array $uniqueIds): array
    {
        $byNumber = [];
        foreach ($results as $index => $result) {
            $byNumber['n' . self::normalized(self::text(self::at($result, 'trackingNumber')))][] = $index;
        }

        $ordered = [];
        $used = [];
        $missing = [];
        foreach ($requested as $position => $number) {
            $key = 'n' . self::normalized($number);
            if (!isset($byNumber[$key])) {
                $missing[] = $position;
                $ordered[$position] = null;
                continue;
            }
            // FedEx uses numbers again. The unique identifier tells such parcels apart.
            $choice = 0;
            foreach ($byNumber[$key] as $candidate => $index) {
                if (in_array($uniqueIds[$position] ?? '', self::uniqueIds($results[$index]), true)) {
                    $choice = $candidate;
                    break;
                }
            }
            $index = $byNumber[$key][$choice];
            // The same number asked twice can come back once.
            if (count($byNumber[$key]) > 1) {
                array_splice($byNumber[$key], $choice, 1);
            }
            $used[$index] = true;
            $ordered[$position] = $results[$index];
        }

        $extra = array_values(array_diff_key($results, $used));
        if (count($missing) === 1 && count($extra) === 1
            && (count($requested) === 1 || strpos(self::normalized($requested[$missing[0]]), 'DT') === 0)
        ) {
            // A door tag (DT and 12 digits) belongs to a parcel with a number of its own,
            // and the only result answers the only question.
            $ordered[$missing[0]] = $extra[0];
            $extra = [];
        }
        foreach ($missing as $position) {
            if ($ordered[$position] === null) {
                $ordered[$position] = ['trackingNumber' => $requested[$position]];
            }
        }

        return array_merge($ordered, $extra);
    }

    /**
     * @return string[]
     */
    private static function uniqueIds(array $result): array
    {
        $ids = [];
        foreach (self::rows(self::at($result, 'trackResults')) as $track) {
            $id = self::text(self::at($track, 'trackingNumberInfo', 'trackingNumberUniqueId'));
            if ($id !== null) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    private static function completedTrackDetail(array $result): array
    {
        $nothing = [['error' => [
            'code' => 'NO.RESULT',
            'message' => 'FedEx returned no result for this tracking number.',
        ]]];
        $details = [];
        foreach (self::rows(self::at($result, 'trackResults')) ?: $nothing as $track) {
            $details[] = self::trackDetail($track, self::at($result, 'trackingNumber'));
        }

        return [
            'HighestSeverity' => 'SUCCESS',
            'Notifications' => [self::success()],
            'DuplicateWaybill' => count($details) > 1,
            'MoreData' => false,
            'TrackDetailsCount' => count($details),
            'TrackDetails' => $details,
        ];
    }

    /**
     * @param mixed $number the number the result was returned for
     */
    private static function trackDetail(array $track, $number): array
    {
        $error = self::at($track, 'error');
        $package = self::object($track, 'packageDetails');
        $shipment = self::object($track, 'shipmentDetails');
        $delivery = self::object($track, 'deliveryDetails');
        $origin = self::object($track, 'originLocation');
        $destination = self::object($track, 'destinationLocation');
        $hold = self::object($track, 'holdAtLocation');
        $service = self::object($track, 'serviceDetail');
        $dimensions = self::first(self::at($package, 'weightAndDimensions', 'dimensions'));

        return [
            'Notification' => is_array($error) && $error !== [] ? self::problem('ERROR', $error) : self::success(),
            'TrackingNumber' => self::text(self::at($track, 'trackingNumberInfo', 'trackingNumber'))
                ?? self::text($number),
            'TrackingNumberUniqueIdentifier' => self::text(
                self::at($track, 'trackingNumberInfo', 'trackingNumberUniqueId')
            ),
            'StatusDetail' => self::statusDetail($track),
            'InformationNotes' => self::each(self::at($track, 'informationNotes'), [
                'Code' => 'code',
                'Description' => 'description',
            ]),
            'ServiceCommitMessage' => self::text(self::at($track, 'serviceCommitMessage', 'message')),
            'DestinationServiceArea' => self::text(self::at($delivery, 'destinationServiceArea')),
            'DestinationServiceAreaDescription' => self::text(
                self::at($delivery, 'destinationServiceAreaDescription')
            ),
            'CarrierCode' => self::text(self::at($track, 'trackingNumberInfo', 'carrierCode')),
            'OtherIdentifiers' => self::otherIdentifiers($track),
            'Service' => [
                'Type' => self::text(self::at($service, 'type')),
                'Description' => self::text(self::at($service, 'description')),
                'ShortDescription' => self::text(self::at($service, 'shortDescription')),
            ],
            'PackageWeight' => self::weight(self::at($package, 'weightAndDimensions', 'weight')),
            'PackageDimensions' => [
                'Length' => self::integer(self::at($dimensions, 'length')),
                'Width' => self::integer(self::at($dimensions, 'width')),
                'Height' => self::integer(self::at($dimensions, 'height')),
                'Units' => self::text(self::at($dimensions, 'units')),
            ],
            'ShipmentWeight' => self::weight(self::at($shipment, 'weight')),
            'Packaging' => [
                'Type' => self::text(self::at($package, 'packagingDescription', 'type')),
                'Description' => self::text(self::at($package, 'packagingDescription', 'description')),
            ],
            'PhysicalPackagingType' => self::text(self::at($package, 'physicalPackagingType')),
            'PackageSequenceNumber' => self::integer(self::at($package, 'sequenceNumber')),
            'PackageCount' => self::integer(self::at($package, 'count')),
            'ShipmentContentPieceCount' => self::integer(self::at($shipment, 'contentPieceCount')),
            'PackageContentPieceCount' => self::integer(self::at($package, 'contentPieceCount')),
            'NickName' => self::text(self::at($track, 'additionalTrackingInfo', 'nickname')),
            'Notes' => self::text(self::at($track, 'additionalTrackingInfo', 'shipmentNotes')),
            'ShipmentContents' => self::shipmentContents($shipment),
            'PackageContents' => self::texts(self::at($package, 'packageContent')),
            'ReturnDetail' => [
                'Description' => self::text(
                    self::at(self::first(self::at($track, 'returnDetail', 'reasonDetail')), 'description')
                ),
                'AuthorizationName' => self::text(self::at($track, 'returnDetail', 'authorizationName')),
            ],
            'SpecialHandlings' => self::each(self::at($track, 'specialHandlings'), [
                'Type' => 'type',
                'Description' => 'description',
                'PaymentType' => 'paymentType',
            ]),
            'Shipper' => self::contact(self::at($track, 'shipperInformation', 'contact')),
            'PossessionStatus' => self::withShipper($shipment) ? 'SHIPPER' : null,
            'ShipperAddress' => self::address(self::at($track, 'shipperInformation', 'address')),
            'OriginLocationAddress' => self::address(self::at($origin, 'locationContactAndAddress', 'address')),
            'OriginStationId' => self::text(self::at($origin, 'locationId')),
            'DatesOrTimes' => self::each(self::at($track, 'dateAndTimes'), [
                'Type' => 'type',
                'DateOrTimestamp' => 'dateTime',
            ]),
            'DistanceToDestination' => [
                'Value' => self::text(self::at($track, 'distanceToDestination', 'value')),
                'Units' => self::text(self::at($track, 'distanceToDestination', 'units')),
            ],
            'SpecialInstructions' => self::specialInstructions($track),
            'Recipient' => self::contact(self::at($track, 'recipientInformation', 'contact')),
            'LastUpdatedDestinationAddress' => self::address(self::at($track, 'lastUpdatedDestinationAddress')),
            'DestinationAddress' => self::address(self::at($track, 'recipientInformation', 'address')),
            'HoldAtLocationContact' => self::contact(self::at($hold, 'locationContactAndAddress', 'contact')),
            'HoldAtLocationAddress' => self::address(self::at($hold, 'locationContactAndAddress', 'address')),
            'DestinationStationId' => self::text(self::at($destination, 'locationId')),
            'DestinationLocationAddress' => self::address(
                self::at($destination, 'locationContactAndAddress', 'address')
            ),
            'DestinationLocationType' => self::text(self::at($destination, 'locationType')),
            'ActualDeliveryAddress' => self::address(self::at($delivery, 'actualDeliveryAddress')),
            'OfficeOrderDeliveryMethod' => self::upper(self::at($delivery, 'officeOrderDeliveryMethod')),
            'DeliveryLocationType' => self::text(self::at($delivery, 'locationType')),
            'DeliveryLocationDescription' => self::text(self::at($delivery, 'locationDescription')),
            'DeliveryAttempts' => self::integer(self::at($delivery, 'deliveryAttempts')),
            'DeliverySignatureName' => self::text(self::at($delivery, 'signedByName'))
                ?? self::text(self::at($delivery, 'receivedByName')),
            'PieceCountVerificationDetails' => self::pieceCounts($track),
            'AvailableImages' => self::each(self::at($track, 'availableImages'), [
                'Type' => 'type',
                'Size' => 'size',
            ]),
            'NotificationEventsAvailable' => self::texts(self::at($track, 'availableNotifications')),
            'SplitShipmentParts' => self::splitShipments($shipment),
            'DeliveryOptionEligibilityDetails' => self::each(
                self::at($delivery, 'deliveryOptionEligibilityDetails'),
                ['Option' => 'option', 'Eligibility' => 'eligibility']
            ),
            'Events' => self::events($track),
        ];
    }

    /**
     * The schema names the field beforePossessionStatus. Recorded answers have
     * possessionStatus instead, with the opposite meaning.
     */
    private static function withShipper(array $shipment): bool
    {
        return self::at($shipment, 'beforePossessionStatus') === true
            || self::at($shipment, 'possessionStatus') === false;
    }

    private static function statusDetail(array $track): array
    {
        $status = self::object($track, 'latestStatusDetail');
        $code = self::text(self::at($status, 'code')) ?? self::text(self::at($status, 'derivedCode'));

        // The Track API gives the status no time of its own. The latest scan with the same code has it.
        $time = null;
        $latest = null;
        foreach (self::rows(self::at($track, 'scanEvents')) as $event) {
            $codes = [self::text(self::at($event, 'eventType')), self::text(self::at($event, 'derivedStatusCode'))];
            $date = self::text(self::at($event, 'date'));
            if ($code === null || $date === null || !in_array($code, $codes, true)) {
                continue;
            }
            $seconds = (int) strtotime($date);
            if ($latest === null || $seconds > $latest) {
                $time = $date;
                $latest = $seconds;
            }
        }

        return [
            'CreationTime' => $time,
            'Code' => $code,
            'Description' => self::text(self::at($status, 'description'))
                ?? self::text(self::at($status, 'statusByLocale')),
            'Location' => self::address(self::at($status, 'scanLocation')),
            'AncillaryDetails' => self::each(self::at($status, 'ancillaryDetails'), [
                'Reason' => 'reason',
                'ReasonDescription' => 'reasonDescription',
                'Action' => 'action',
                'ActionDescription' => 'actionDescription',
            ]),
            'DelayDetail' => self::delay(self::at($status, 'delayDetail')),
        ];
    }

    private static function events(array $track): array
    {
        $events = [];
        foreach (self::rows(self::at($track, 'scanEvents')) as $event) {
            $events[] = [
                'Timestamp' => self::text(self::at($event, 'date')),
                'EventType' => self::text(self::at($event, 'eventType')),
                'EventDescription' => self::text(self::at($event, 'eventDescription')),
                'StatusExceptionCode' => self::text(self::at($event, 'exceptionCode')),
                'StatusExceptionDescription' => self::text(self::at($event, 'exceptionDescription')),
                'DelayDetail' => self::delay(self::at($event, 'delayDetail')),
                'Address' => self::address(self::at($event, 'scanLocation')),
                'StationId' => self::text(self::at($event, 'locationId')),
                'ArrivalLocation' => self::text(self::at($event, 'locationType')),
            ];
        }

        return $events;
    }

    private static function otherIdentifiers(array $track): array
    {
        $identifiers = [];
        foreach (self::rows(self::at($track, 'additionalTrackingInfo', 'packageIdentifiers')) as $identifier) {
            // The schema names the field value. Recorded answers have values.
            $values = self::texts(self::at($identifier, 'values')) ?: self::texts(self::at($identifier, 'value'));
            foreach ($values as $value) {
                $identifiers[] = [
                    'PackageIdentifier' => [
                        'Type' => self::text(self::at($identifier, 'type')),
                        'Value' => $value,
                    ],
                    'TrackingNumberUniqueIdentifier' => self::text(self::at($identifier, 'trackingNumberUniqueId')),
                    'CarrierCode' => self::text(self::at($identifier, 'carrierCode')),
                ];
            }
        }

        return $identifiers;
    }

    private static function shipmentContents(array $shipment): array
    {
        $contents = [];
        foreach (self::rows(self::at($shipment, 'contents')) as $content) {
            $contents[] = [
                'PartNumber' => self::text(self::at($content, 'partNumber')),
                'ItemNumber' => self::text(self::at($content, 'itemNumber')),
                'ReceivedQuantity' => self::integer(self::at($content, 'receivedQuantity')),
                'Description' => self::text(self::at($content, 'description')),
            ];
        }

        return $contents;
    }

    private static function splitShipments(array $shipment): array
    {
        $parts = [];
        foreach (self::rows(self::at($shipment, 'splitShipments')) as $part) {
            $parts[] = [
                'PieceCount' => self::integer(self::at($part, 'pieceCount')),
                'Timestamp' => self::text(self::at($part, 'timestamp')),
                'StatusCode' => self::text(self::at($part, 'statusCode')),
                'StatusDescription' => self::text(self::at($part, 'statusDescription')),
            ];
        }

        return $parts;
    }

    private static function pieceCounts(array $track): array
    {
        $counts = [];
        foreach (self::rows(self::at($track, 'pieceCounts')) as $count) {
            $counts[] = [
                'CountLocationType' => self::text(self::at($count, 'type')),
                'Count' => self::integer(self::at($count, 'count')),
                'Description' => self::text(self::at($count, 'description')),
            ];
        }

        return $counts;
    }

    private static function specialInstructions(array $track): array
    {
        $instructions = [];
        foreach (self::rows(self::at($track, 'customDeliveryOptions')) as $option) {
            $windows = [];
            foreach (self::rows(self::at($option, 'requestedAppointmentDetail', 'window')) as $window) {
                $windows[] = [
                    'Type' => self::text(self::at($window, 'type')),
                    'Window' => [
                        'Begins' => self::text(self::at($window, 'window', 'begins')),
                        'Ends' => self::text(self::at($window, 'window', 'ends')),
                    ],
                    'Description' => self::text(self::at($window, 'description')),
                ];
            }
            $instructions[] = [
                'Description' => self::text(self::at($option, 'description')),
                'DeliveryOption' => self::text(self::at($option, 'type')),
                'StatusDetail' => ['Status' => self::text(self::at($option, 'status'))],
                'RequestedAppointmentTime' => [
                    'Date' => self::text(self::at($option, 'requestedAppointmentDetail', 'date')),
                    'WindowDetails' => $windows,
                ],
            ];
        }

        return $instructions;
    }

    /**
     * @param mixed $address
     */
    private static function address($address): array
    {
        $residential = self::at($address, 'residential');

        return [
            'StreetLines' => self::texts(self::at($address, 'streetLines')),
            'City' => self::text(self::at($address, 'city')),
            'StateOrProvinceCode' => self::text(self::at($address, 'stateOrProvinceCode')),
            'PostalCode' => self::text(self::at($address, 'postalCode')),
            'CountryCode' => self::text(self::at($address, 'countryCode')),
            'CountryName' => self::text(self::at($address, 'countryName')),
            'Residential' => is_bool($residential) ? $residential : null,
        ];
    }

    /**
     * @param mixed $contact
     */
    private static function contact($contact): array
    {
        return [
            'PersonName' => self::text(self::at($contact, 'personName')),
            'CompanyName' => self::text(self::at($contact, 'companyName')),
            'PhoneNumber' => self::text(self::at($contact, 'phoneNumber')),
        ];
    }

    /**
     * @param mixed $delay
     */
    private static function delay($delay): array
    {
        return [
            'DelayType' => self::text(self::at($delay, 'type')),
            'SubDelayType' => self::text(self::at($delay, 'subType')),
            'ServiceDelayStatus' => self::text(self::at($delay, 'status')),
        ];
    }

    /**
     * FedEx can list the weight in several units. The old reply had room for one.
     *
     * @param mixed $weights
     */
    private static function weight($weights): array
    {
        $weight = self::first($weights);

        return [
            'Units' => self::text(self::at($weight, 'unit')),
            'Value' => self::text(self::at($weight, 'value')),
        ];
    }

    private static function success(): array
    {
        $message = 'Request was successfully processed.';

        return [
            'Severity' => 'SUCCESS',
            'Source' => 'trck',
            'Code' => '0',
            'Message' => $message,
            'LocalizedMessage' => $message,
        ];
    }

    private static function problem(string $severity, array $error): array
    {
        $message = self::text(self::at($error, 'message'));
        $parameters = [];
        foreach (self::rows(self::at($error, 'parameterList')) as $parameter) {
            $parameters[] = [
                'Id' => self::text(self::at($parameter, 'key')),
                'Value' => self::text(self::at($parameter, 'value')),
            ];
        }

        return [
            'Severity' => $severity,
            'Source' => 'trck',
            'Code' => self::text(self::at($error, 'code')),
            'Message' => $message,
            'LocalizedMessage' => $message,
            'MessageParameters' => $parameters,
        ];
    }

    /**
     * The schema describes a list of objects, its example shows one string. Both are read.
     *
     * @param mixed $alerts
     */
    private static function alerts($alerts): array
    {
        if ($alerts === null || $alerts === '') {
            return [];
        }
        $notifications = [];
        foreach (self::entries($alerts) as $alert) {
            if (is_string($alert)) {
                $parts = preg_split('/\s+-\s+/', $alert, 2);
                $alert = count($parts) === 2
                    ? ['code' => $parts[0], 'message' => $parts[1]]
                    : ['message' => $alert];
            }
            if (is_array($alert)) {
                $severity = self::at($alert, 'alertType') === 'NOTE' ? 'NOTE' : 'WARNING';
                $notifications[] = self::problem($severity, $alert);
            }
        }

        return $notifications;
    }

    private static function highest(array $notifications): string
    {
        $highest = 0;
        foreach ($notifications as $notification) {
            $highest = max($highest, (int) array_search($notification['Severity'], self::SEVERITIES, true));
        }

        return self::SEVERITIES[$highest];
    }

    /**
     * Renames the text fields of every entry of a list.
     *
     * @param mixed                 $list
     * @param array<string, string> $names new name => name in the Track API
     */
    private static function each($list, array $names): array
    {
        $entries = [];
        foreach (self::rows($list) as $row) {
            $entry = [];
            foreach ($names as $new => $old) {
                $entry[$new] = self::text(self::at($row, $old));
            }
            $entries[] = $entry;
        }

        return $entries;
    }

    /**
     * The value at a path of keys, or null.
     *
     * @param mixed $data
     * @return mixed
     */
    private static function at($data, string ...$path)
    {
        foreach ($path as $key) {
            if (!is_array($data) || !isset($data[$key])) {
                return null;
            }
            $data = $data[$key];
        }

        return $data;
    }

    private static function object(array $data, string $key): array
    {
        $value = self::at($data, $key);

        return is_array($value) ? $value : [];
    }

    /**
     * @param mixed $value a list, or a single entry
     */
    private static function entries($value): array
    {
        if ($value === null) {
            return [];
        }

        return is_array($value) && ($value === [] || self::isList($value)) ? $value : [$value];
    }

    /**
     * The entries of a list that are objects.
     *
     * @param mixed $value
     * @return array[]
     */
    private static function rows($value): array
    {
        return array_values(array_filter(self::entries($value), 'is_array'));
    }

    /**
     * @param mixed $value
     */
    private static function first($value): array
    {
        return self::rows($value)[0] ?? [];
    }

    /**
     * @param mixed $value
     * @return string[]
     */
    private static function texts($value): array
    {
        $texts = [];
        foreach (self::entries($value) as $entry) {
            $text = self::text($entry);
            if ($text !== null) {
                $texts[] = $text;
            }
        }

        return $texts;
    }

    /**
     * @param mixed $value
     */
    private static function text($value): ?string
    {
        if (is_float($value)) {
            // Unlike a cast, this does not depend on the locale in PHP 7.
            return (string) json_encode($value);
        }

        return (is_string($value) && $value !== '') || is_int($value) ? (string) $value : null;
    }

    /**
     * @param mixed $value
     */
    private static function upper($value): ?string
    {
        $text = self::text($value);

        return $text === null ? null : strtoupper($text);
    }

    /**
     * @param mixed $value
     */
    private static function integer($value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private static function normalized(?string $number): string
    {
        return strtoupper((string) preg_replace('/[\s-]+/', '', (string) $number));
    }

    private static function isList(array $value): bool
    {
        return array_keys($value) === range(0, count($value) - 1);
    }

    /**
     * Leaves out what FedEx did not send.
     */
    private static function clean(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = self::clean($value);
            }
            if ($value !== null && $value !== '' && $value !== []) {
                $clean[$key] = $value;
            }
        }

        return $data !== [] && self::isList($data) ? array_values($clean) : $clean;
    }

    private static function toObject(array $data): \stdClass
    {
        $object = new \stdClass();
        foreach ($data as $name => $value) {
            $object->$name = self::soapValue($value);
        }

        return $object;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function soapValue($value)
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!self::isList($value)) {
            return self::toObject($value);
        }

        return count($value) === 1 ? self::soapValue($value[0]) : array_map([self::class, 'soapValue'], $value);
    }
}

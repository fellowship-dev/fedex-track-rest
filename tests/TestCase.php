<?php

namespace EonFoundry\FedEx\Tests;

use EonFoundry\FedEx\Rest\Response;
use EonFoundry\FedEx\TrackService\ComplexType;
use EonFoundry\FedEx\TrackService\SimpleType;

abstract class TestCase extends \PHPUnit\Framework\TestCase
{
    const KEY = 'test-api-key';
    const SECRET = 'test-secret-key';

    protected static function json(string $name): array
    {
        return json_decode((string) file_get_contents(__DIR__ . '/fixtures/' . $name . '.json'), true);
    }

    protected static function answer(string $name): Response
    {
        return new Response((int) substr($name, -3), (string) file_get_contents(__DIR__ . '/fixtures/' . $name . '.json'));
    }

    /**
     * A success whose parcels are copies of the documented one, without its error.
     *
     * @param array<int, array> $parcels tracking number and the fields to change
     */
    protected static function parcels(array $parcels): Response
    {
        $answer = self::json('track-200');
        $example = $answer['output']['completeTrackResults'][0]['trackResults'][0];
        unset($example['error'], $answer['output']['alerts']);
        $answer['output']['completeTrackResults'] = [];
        foreach ($parcels as $parcel) {
            $track = array_replace($example, $parcel[1] ?? []);
            $track['trackingNumberInfo']['trackingNumber'] = $parcel[0];
            $answer['output']['completeTrackResults'][] = [
                'trackingNumber' => $parcel[0],
                'trackResults' => [$track],
            ];
        }

        return new Response(200, (string) json_encode($answer));
    }

    /**
     * Built the way the example of the old library builds it.
     *
     * @param int|string ...$numbers
     */
    protected static function trackRequest(...$numbers): ComplexType\TrackRequest
    {
        $request = new ComplexType\TrackRequest();
        $request->WebAuthenticationDetail->UserCredential->Key = self::KEY;
        $request->WebAuthenticationDetail->UserCredential->Password = self::SECRET;
        $request->ClientDetail->AccountNumber = '123456789';
        $request->ClientDetail->MeterNumber = '8468376';
        $request->Version->ServiceId = 'trck';
        $request->Version->Major = 20;
        $request->Version->Intermediate = 0;
        $request->Version->Minor = 0;
        $request->ProcessingOptions = [SimpleType\TrackRequestProcessingOptionType::_INCLUDE_DETAILED_SCANS];

        $selections = [];
        foreach ($numbers as $number) {
            $selections[] = new ComplexType\TrackSelectionDetail();
        }
        $request->SelectionDetails = $selections;
        foreach ($numbers as $i => $number) {
            $request->SelectionDetails[$i]->PackageIdentifier->Value = $number;
            $request->SelectionDetails[$i]->PackageIdentifier->Type
                = SimpleType\TrackIdentifierType::_TRACKING_NUMBER_OR_DOORTAG;
        }

        return $request;
    }
}

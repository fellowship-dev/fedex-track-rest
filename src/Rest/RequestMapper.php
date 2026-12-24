<?php

namespace EonFoundry\FedEx\Rest;

use EonFoundry\FedEx\Exception\UnsupportedRequestException;
use EonFoundry\FedEx\TrackService\ComplexType\TrackRequest;
use EonFoundry\FedEx\TrackService\SimpleType\TrackIdentifierType;
use EonFoundry\FedEx\TrackService\SimpleType\TrackRequestProcessingOptionType;

/**
 * Turns a TrackRequest into the body and headers of POST /track/v1/trackingnumbers.
 *
 * @internal
 */
final class RequestMapper
{
    /**
     * @throws UnsupportedRequestException
     */
    public static function body(TrackRequest $request): string
    {
        $parent = $request->WebAuthenticationDetail->ParentCredential;
        if ((string) $parent->Key !== '' || (string) $parent->Password !== '') {
            throw new UnsupportedRequestException('ParentCredential (integrator accounts) is not supported');
        }

        $options = array_map('strval', (array) $request->ProcessingOptions);
        $json = json_encode([
            'includeDetailedScans' => in_array(
                TrackRequestProcessingOptionType::_INCLUDE_DETAILED_SCANS,
                $options,
                true
            ),
            'trackingInfo' => array_map([self::class, 'trackingInfo'], array_values((array) $request->SelectionDetails)),
        ]);
        if ($json === false) {
            throw new UnsupportedRequestException('The request is not valid UTF-8');
        }

        return $json;
    }

    /**
     * @return array<string, string>
     */
    public static function headers(TrackRequest $request): array
    {
        $headers = ['X-locale' => self::locale($request)];
        $id = self::headerValue((string) $request->TransactionDetail->CustomerTransactionId);
        if ($id !== '') {
            $headers['x-customer-transaction-id'] = $id;
        }

        return $headers;
    }

    /**
     * The tracking numbers in the order of the request.
     *
     * @return string[]
     */
    public static function trackingNumbers(TrackRequest $request): array
    {
        $numbers = [];
        foreach ((array) $request->SelectionDetails as $selection) {
            $numbers[] = trim((string) $selection->PackageIdentifier->Value);
        }

        return $numbers;
    }

    /**
     * The unique identifiers in the order of the request, '' where there is none.
     *
     * @return string[]
     */
    public static function uniqueIds(TrackRequest $request): array
    {
        $ids = [];
        foreach ((array) $request->SelectionDetails as $selection) {
            $ids[] = trim((string) $selection->TrackingNumberUniqueIdentifier);
        }

        return $ids;
    }

    /**
     * @param \EonFoundry\FedEx\TrackService\ComplexType\TrackSelectionDetail $selection
     */
    private static function trackingInfo($selection): array
    {
        $type = (string) $selection->PackageIdentifier->Type;
        if ($type !== '' && $type !== TrackIdentifierType::_TRACKING_NUMBER_OR_DOORTAG) {
            throw new UnsupportedRequestException(
                'Only TRACKING_NUMBER_OR_DOORTAG is supported, not ' . $type
            );
        }

        $number = self::filled([
            'trackingNumber' => $selection->PackageIdentifier->Value,
            'carrierCode' => $selection->CarrierCode,
            'trackingNumberUniqueId' => $selection->TrackingNumberUniqueIdentifier,
        ]);

        return self::filled([
            'shipDateBegin' => $selection->ShipDateRangeBegin,
            'shipDateEnd' => $selection->ShipDateRangeEnd,
        ]) + ['trackingNumberInfo' => $number + ['trackingNumber' => '']];
    }

    private static function filled(array $values): array
    {
        $filled = [];
        foreach ($values as $name => $value) {
            $value = trim((string) $value);
            if ($value !== '') {
                $filled[$name] = $value;
            }
        }

        return $filled;
    }

    private static function locale(TrackRequest $request): string
    {
        foreach ([$request->TransactionDetail->Localization, $request->ClientDetail->Localization] as $localization) {
            $language = self::headerValue((string) $localization->LanguageCode);
            $country = self::headerValue((string) $localization->LocaleCode);
            if ($language !== '') {
                $language = strtolower($language);
                if ($country === '' && $language === 'en') {
                    $country = 'US';
                }

                return $language . ($country === '' ? '' : '_' . strtoupper($country));
            }
        }

        return 'en_US';
    }

    private static function headerValue(string $value): string
    {
        return trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', $value));
    }
}

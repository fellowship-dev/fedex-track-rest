<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string|string[] $StreetLines
 * @property string $City
 * @property string $StateOrProvinceCode
 * @property string $PostalCode
 * @property string $UrbanizationCode
 * @property string $CountryCode
 * @property string $CountryName
 * @property bool $Residential
 * @property string $GeographicCoordinates
 */
class Address extends AbstractComplexType
{
    const FIELDS = [
        'StreetLines' => '',
        'City' => '',
        'StateOrProvinceCode' => '',
        'PostalCode' => '',
        'UrbanizationCode' => '',
        'CountryCode' => '',
        'CountryName' => '',
        'Residential' => '',
        'GeographicCoordinates' => '',
    ];
}

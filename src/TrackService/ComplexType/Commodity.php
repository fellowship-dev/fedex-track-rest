<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $CommodityId
 * @property string $Name
 * @property int $NumberOfPieces
 * @property string $Description
 * @property string $Purpose
 * @property string $CountryOfManufacture
 * @property string $HarmonizedCode
 * @property Weight $Weight
 * @property string $Quantity
 * @property string $QuantityUnits
 * @property Measure[] $AdditionalMeasures
 * @property Money $UnitPrice
 * @property Money $CustomsValue
 * @property EdtExciseCondition[] $ExciseConditions
 * @property string $ExportLicenseNumber
 * @property string $ExportLicenseExpirationDate
 * @property string $CIMarksAndNumbers
 * @property string $PartNumber
 * @property UsmcaCommodityDetail $UsmcaDetail
 */
class Commodity extends AbstractComplexType
{
    const FIELDS = [
        'CommodityId' => '',
        'Name' => '',
        'NumberOfPieces' => '',
        'Description' => '',
        'Purpose' => '',
        'CountryOfManufacture' => '',
        'HarmonizedCode' => '',
        'Weight' => 'Weight',
        'Quantity' => '',
        'QuantityUnits' => '',
        'AdditionalMeasures' => 'Measure[]',
        'UnitPrice' => 'Money',
        'CustomsValue' => 'Money',
        'ExciseConditions' => 'EdtExciseCondition[]',
        'ExportLicenseNumber' => '',
        'ExportLicenseExpirationDate' => '',
        'CIMarksAndNumbers' => '',
        'PartNumber' => '',
        'UsmcaDetail' => 'UsmcaCommodityDetail',
    ];
}

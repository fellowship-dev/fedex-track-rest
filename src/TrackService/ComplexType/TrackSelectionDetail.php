<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $CarrierCode
 * @property string $OperatingCompany
 * @property TrackPackageIdentifier $PackageIdentifier
 * @property string $TrackingNumberUniqueIdentifier
 * @property string $FormId
 * @property string $ShipDateRangeBegin
 * @property string $ShipDateRangeEnd
 * @property string $ShipmentAccountNumber
 * @property string $SecureSpodAccount
 * @property Address $Destination
 * @property PagingDetail $PagingDetail
 * @property int $CustomerSpecifiedTimeOutValueInMilliseconds
 */
class TrackSelectionDetail extends AbstractComplexType
{
    const FIELDS = [
        'CarrierCode' => '',
        'OperatingCompany' => '',
        'PackageIdentifier' => 'TrackPackageIdentifier',
        'TrackingNumberUniqueIdentifier' => '',
        'FormId' => '',
        'ShipDateRangeBegin' => '',
        'ShipDateRangeEnd' => '',
        'ShipmentAccountNumber' => '',
        'SecureSpodAccount' => '',
        'Destination' => 'Address',
        'PagingDetail' => 'PagingDetail',
        'CustomerSpecifiedTimeOutValueInMilliseconds' => '',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Timestamp
 * @property string $EventType
 * @property string $EventDescription
 * @property string $StatusExceptionCode
 * @property string $StatusExceptionDescription
 * @property TrackDelayDetail $DelayDetail
 * @property string $BarcodeEntryType
 * @property Address $Address
 * @property string $StationId
 * @property string $ArrivalLocation
 */
class TrackEvent extends AbstractComplexType
{
    const FIELDS = [
        'Timestamp' => '',
        'EventType' => '',
        'EventDescription' => '',
        'StatusExceptionCode' => '',
        'StatusExceptionDescription' => '',
        'DelayDetail' => 'TrackDelayDetail',
        'BarcodeEntryType' => '',
        'Address' => 'Address',
        'StationId' => '',
        'ArrivalLocation' => '',
    ];
}

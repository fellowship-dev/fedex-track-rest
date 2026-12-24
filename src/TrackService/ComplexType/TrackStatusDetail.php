<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $CreationTime
 * @property string $Code
 * @property string $Description
 * @property Address $Location
 * @property TrackStatusAncillaryDetail[] $AncillaryDetails
 * @property TrackDelayDetail $DelayDetail
 */
class TrackStatusDetail extends AbstractComplexType
{
    const FIELDS = [
        'CreationTime' => '',
        'Code' => '',
        'Description' => '',
        'Location' => 'Address',
        'AncillaryDetails' => 'TrackStatusAncillaryDetail[]',
        'DelayDetail' => 'TrackDelayDetail',
    ];
}

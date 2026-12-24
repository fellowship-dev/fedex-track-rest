<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $EstimatedTimeOfArrival
 * @property string $Reason
 * @property string $Status
 * @property string $StatusDescription
 * @property string $StatusTime
 */
class TrackAdvanceNotificationDetail extends AbstractComplexType
{
    const FIELDS = [
        'EstimatedTimeOfArrival' => '',
        'Reason' => '',
        'Status' => '',
        'StatusDescription' => '',
        'StatusTime' => '',
    ];
}

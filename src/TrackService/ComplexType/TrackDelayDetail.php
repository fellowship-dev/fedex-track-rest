<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $DelayType
 * @property string $SubDelayType
 * @property string $ServiceDelayStatus
 */
class TrackDelayDetail extends AbstractComplexType
{
    const FIELDS = [
        'DelayType' => '',
        'SubDelayType' => '',
        'ServiceDelayStatus' => '',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $DateOrTimestamp
 */
class TrackingDateOrTimestamp extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'DateOrTimestamp' => '',
    ];
}

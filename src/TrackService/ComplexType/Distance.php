<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Value
 * @property string $Units
 */
class Distance extends AbstractComplexType
{
    const FIELDS = [
        'Value' => '',
        'Units' => '',
    ];
}

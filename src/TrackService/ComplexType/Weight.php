<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Units
 * @property string $Value
 */
class Weight extends AbstractComplexType
{
    const FIELDS = [
        'Units' => '',
        'Value' => '',
    ];
}

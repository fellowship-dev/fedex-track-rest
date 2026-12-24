<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Quantity
 * @property string $Units
 */
class Measure extends AbstractComplexType
{
    const FIELDS = [
        'Quantity' => '',
        'Units' => '',
    ];
}

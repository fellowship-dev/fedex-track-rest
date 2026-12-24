<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property int $Length
 * @property int $Width
 * @property int $Height
 * @property string $Units
 */
class Dimensions extends AbstractComplexType
{
    const FIELDS = [
        'Length' => '',
        'Width' => '',
        'Height' => '',
        'Units' => '',
    ];
}

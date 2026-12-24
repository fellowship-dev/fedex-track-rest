<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Status
 * @property string $StatusCreateTime
 */
class SpecialInstructionStatusDetail extends AbstractComplexType
{
    const FIELDS = [
        'Status' => '',
        'StatusCreateTime' => '',
    ];
}

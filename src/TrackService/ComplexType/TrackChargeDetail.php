<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property Money $ChargeAmount
 */
class TrackChargeDetail extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'ChargeAmount' => 'Money',
    ];
}

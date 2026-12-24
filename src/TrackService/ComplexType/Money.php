<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Currency
 * @property string $Amount
 */
class Money extends AbstractComplexType
{
    const FIELDS = [
        'Currency' => '',
        'Amount' => '',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $Description
 * @property string $PaymentType
 */
class TrackSpecialHandling extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Description' => '',
        'PaymentType' => '',
    ];
}

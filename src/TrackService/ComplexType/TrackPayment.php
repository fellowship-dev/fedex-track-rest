<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Classification
 * @property string $Type
 * @property string $Description
 * @property string $PayorAccountNumber
 */
class TrackPayment extends AbstractComplexType
{
    const FIELDS = [
        'Classification' => '',
        'Type' => '',
        'Description' => '',
        'PayorAccountNumber' => '',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $Description
 */
class CustomsOptionDetail extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Description' => '',
    ];
}

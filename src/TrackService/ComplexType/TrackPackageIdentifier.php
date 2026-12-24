<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $Value
 */
class TrackPackageIdentifier extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Value' => '',
    ];
}

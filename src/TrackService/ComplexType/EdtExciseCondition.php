<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Category
 * @property string $Value
 */
class EdtExciseCondition extends AbstractComplexType
{
    const FIELDS = [
        'Category' => '',
        'Value' => '',
    ];
}

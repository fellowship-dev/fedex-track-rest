<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $Size
 */
class AvailableImagesDetail extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Size' => '',
    ];
}

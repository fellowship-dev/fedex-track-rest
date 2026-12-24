<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property string $Description
 * @property string $ShortDescription
 */
class TrackServiceDescriptionDetail extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Description' => '',
        'ShortDescription' => '',
    ];
}

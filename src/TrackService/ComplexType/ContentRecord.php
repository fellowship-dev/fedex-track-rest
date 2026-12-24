<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $PartNumber
 * @property string $ItemNumber
 * @property int $ReceivedQuantity
 * @property string $Description
 */
class ContentRecord extends AbstractComplexType
{
    const FIELDS = [
        'PartNumber' => '',
        'ItemNumber' => '',
        'ReceivedQuantity' => '',
        'Description' => '',
    ];
}

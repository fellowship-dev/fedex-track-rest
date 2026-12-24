<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $MovementStatus
 * @property string $LabelType
 * @property string $Description
 * @property string $AuthorizationName
 */
class TrackReturnDetail extends AbstractComplexType
{
    const FIELDS = [
        'MovementStatus' => '',
        'LabelType' => '',
        'Description' => '',
        'AuthorizationName' => '',
    ];
}

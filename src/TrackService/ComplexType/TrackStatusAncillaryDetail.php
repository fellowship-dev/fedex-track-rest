<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Reason
 * @property string $ReasonDescription
 * @property string $Action
 * @property string $ActionDescription
 */
class TrackStatusAncillaryDetail extends AbstractComplexType
{
    const FIELDS = [
        'Reason' => '',
        'ReasonDescription' => '',
        'Action' => '',
        'ActionDescription' => '',
    ];
}

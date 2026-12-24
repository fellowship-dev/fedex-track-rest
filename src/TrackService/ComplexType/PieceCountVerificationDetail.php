<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $CountLocationType
 * @property int $Count
 * @property string $Description
 */
class PieceCountVerificationDetail extends AbstractComplexType
{
    const FIELDS = [
        'CountLocationType' => '',
        'Count' => '',
        'Description' => '',
    ];
}

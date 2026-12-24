<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property int $PieceCount
 * @property string $Timestamp
 * @property string $StatusCode
 * @property string $StatusDescription
 */
class TrackSplitShipmentPart extends AbstractComplexType
{
    const FIELDS = [
        'PieceCount' => '',
        'Timestamp' => '',
        'StatusCode' => '',
        'StatusDescription' => '',
    ];
}

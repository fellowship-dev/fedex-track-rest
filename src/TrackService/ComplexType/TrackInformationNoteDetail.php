<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Code
 * @property string $Description
 */
class TrackInformationNoteDetail extends AbstractComplexType
{
    const FIELDS = [
        'Code' => '',
        'Description' => '',
    ];
}

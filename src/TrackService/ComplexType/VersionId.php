<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $ServiceId
 * @property int $Major
 * @property int $Intermediate
 * @property int $Minor
 */
class VersionId extends AbstractComplexType
{
    const FIELDS = [
        'ServiceId' => '',
        'Major' => '',
        'Intermediate' => '',
        'Minor' => '',
    ];
}

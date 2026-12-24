<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Begins
 * @property string $Ends
 */
class LocalTimeRange extends AbstractComplexType
{
    const FIELDS = [
        'Begins' => '',
        'Ends' => '',
    ];
}

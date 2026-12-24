<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Type
 * @property LocalTimeRange $Window
 * @property string $Description
 */
class AppointmentTimeDetail extends AbstractComplexType
{
    const FIELDS = [
        'Type' => '',
        'Window' => 'LocalTimeRange',
        'Description' => '',
    ];
}

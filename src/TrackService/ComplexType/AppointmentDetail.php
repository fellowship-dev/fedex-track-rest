<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Date
 * @property AppointmentTimeDetail[] $WindowDetails
 */
class AppointmentDetail extends AbstractComplexType
{
    const FIELDS = [
        'Date' => '',
        'WindowDetails' => 'AppointmentTimeDetail[]',
    ];
}

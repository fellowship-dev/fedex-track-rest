<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Description
 * @property string $DeliveryOption
 * @property SpecialInstructionStatusDetail $StatusDetail
 * @property string $OriginalEstimatedDeliveryTimestamp
 * @property string $OriginalRequestTime
 * @property AppointmentDetail $RequestedAppointmentTime
 */
class TrackSpecialInstruction extends AbstractComplexType
{
    const FIELDS = [
        'Description' => '',
        'DeliveryOption' => '',
        'StatusDetail' => 'SpecialInstructionStatusDetail',
        'OriginalEstimatedDeliveryTimestamp' => '',
        'OriginalRequestTime' => '',
        'RequestedAppointmentTime' => 'AppointmentDetail',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Option
 * @property string $Eligibility
 */
class DeliveryOptionEligibilityDetail extends AbstractComplexType
{
    const FIELDS = [
        'Option' => '',
        'Eligibility' => '',
    ];
}

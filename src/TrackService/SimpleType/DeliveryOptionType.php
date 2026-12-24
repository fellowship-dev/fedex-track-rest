<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class DeliveryOptionType extends AbstractSimpleType
{
    const _INDIRECT_SIGNATURE_RELEASE = 'INDIRECT_SIGNATURE_RELEASE';
    const _REDIRECT_TO_HOLD_AT_LOCATION = 'REDIRECT_TO_HOLD_AT_LOCATION';
    const _REROUTE = 'REROUTE';
    const _RESCHEDULE = 'RESCHEDULE';
}

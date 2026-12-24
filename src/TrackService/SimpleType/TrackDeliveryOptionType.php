<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackDeliveryOptionType extends AbstractSimpleType
{
    const _APPOINTMENT = 'APPOINTMENT';
    const _DATE_CERTAIN = 'DATE_CERTAIN';
    const _ELECTRONIC_SIGNATURE_RELEASE = 'ELECTRONIC_SIGNATURE_RELEASE';
    const _EVENING = 'EVENING';
    const _REDIRECT_TO_HOLD_AT_LOCATION = 'REDIRECT_TO_HOLD_AT_LOCATION';
    const _REROUTE = 'REROUTE';
}

<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class AppointmentWindowType extends AbstractSimpleType
{
    const _AFTERNOON = 'AFTERNOON';
    const _LATE_AFTERNOON = 'LATE_AFTERNOON';
    const _MID_DAY = 'MID_DAY';
    const _MORNING = 'MORNING';
}

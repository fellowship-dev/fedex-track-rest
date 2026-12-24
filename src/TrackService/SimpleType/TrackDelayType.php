<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackDelayType extends AbstractSimpleType
{
    const _CUSTOMS = 'CUSTOMS';
    const _GENERAL = 'GENERAL';
    const _LOCAL = 'LOCAL';
    const _OPERATIONAL = 'OPERATIONAL';
    const _WEATHER = 'WEATHER';
}

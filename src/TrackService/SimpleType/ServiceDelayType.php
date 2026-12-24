<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class ServiceDelayType extends AbstractSimpleType
{
    const _DELAYED = 'DELAYED';
    const _EARLY = 'EARLY';
    const _ON_TIME = 'ON_TIME';
}

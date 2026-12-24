<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackReturnMovementStatusType extends AbstractSimpleType
{
    const _MOVEMENT_OCCURRED = 'MOVEMENT_OCCURRED';
    const _NO_MOVEMENT = 'NO_MOVEMENT';
}

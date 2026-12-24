<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class SpecialInstructionsStatusCode extends AbstractSimpleType
{
    const _ACCEPTED = 'ACCEPTED';
    const _CANCELLED = 'CANCELLED';
    const _DENIED = 'DENIED';
    const _HELD = 'HELD';
    const _MODIFIED = 'MODIFIED';
    const _RELINQUISHED = 'RELINQUISHED';
    const _REQUESTED = 'REQUESTED';
    const _SET = 'SET';
}

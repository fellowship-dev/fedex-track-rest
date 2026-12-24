<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackRequestProcessingOptionType extends AbstractSimpleType
{
    const _ALLOW_PARTIAL_RESULTS = 'ALLOW_PARTIAL_RESULTS';
    const _INCLUDE_DETAILED_SCANS = 'INCLUDE_DETAILED_SCANS';
}

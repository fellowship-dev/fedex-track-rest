<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class BarcodeEntryType extends AbstractSimpleType
{
    const _MANUAL_ENTRY = 'MANUAL_ENTRY';
    const _SCAN = 'SCAN';
}

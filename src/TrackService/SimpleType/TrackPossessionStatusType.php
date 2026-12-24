<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackPossessionStatusType extends AbstractSimpleType
{
    const _BROKER = 'BROKER';
    const _CARRIER = 'CARRIER';
    const _CUSTOMS = 'CUSTOMS';
    const _RECIPIENT = 'RECIPIENT';
    const _SHIPPER = 'SHIPPER';
    const _SPLIT_STATUS = 'SPLIT_STATUS';
    const _TRANSFER_PARTNER = 'TRANSFER_PARTNER';
}

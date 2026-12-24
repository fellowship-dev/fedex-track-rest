<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Status
 * @property string $Description
 */
class TrackReconciliation extends AbstractComplexType
{
    const FIELDS = [
        'Status' => '',
        'Description' => '',
    ];
}

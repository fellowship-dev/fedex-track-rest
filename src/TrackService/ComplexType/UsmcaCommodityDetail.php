<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $OriginCriterion
 */
class UsmcaCommodityDetail extends AbstractComplexType
{
    const FIELDS = [
        'OriginCriterion' => '',
    ];
}

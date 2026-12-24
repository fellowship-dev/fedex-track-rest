<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $PagingToken
 * @property int $NumberOfResultsPerPage
 */
class PagingDetail extends AbstractComplexType
{
    const FIELDS = [
        'PagingToken' => '',
        'NumberOfResultsPerPage' => '',
    ];
}

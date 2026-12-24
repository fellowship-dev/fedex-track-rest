<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Id
 * @property string $StatusCode
 * @property string $StatusDescription
 * @property string $CreateTime
 */
class CustomerExceptionRequestDetail extends AbstractComplexType
{
    const FIELDS = [
        'Id' => '',
        'StatusCode' => '',
        'StatusDescription' => '',
        'CreateTime' => '',
    ];
}

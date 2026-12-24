<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Id
 * @property string $Value
 */
class NotificationParameter extends AbstractComplexType
{
    const FIELDS = [
        'Id' => '',
        'Value' => '',
    ];
}

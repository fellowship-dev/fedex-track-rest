<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Severity
 * @property string $Source
 * @property string $Code
 * @property string $Message
 * @property string $LocalizedMessage
 * @property NotificationParameter[] $MessageParameters
 */
class Notification extends AbstractComplexType
{
    const FIELDS = [
        'Severity' => '',
        'Source' => '',
        'Code' => '',
        'Message' => '',
        'LocalizedMessage' => '',
        'MessageParameters' => 'NotificationParameter[]',
    ];
}

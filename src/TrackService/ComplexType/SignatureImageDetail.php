<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Image
 * @property Notification[] $Notifications
 */
class SignatureImageDetail extends AbstractComplexType
{
    const FIELDS = [
        'Image' => '',
        'Notifications' => 'Notification[]',
    ];
}

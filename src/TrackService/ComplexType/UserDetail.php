<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $UserId
 * @property string $Password
 * @property string $UniqueUserId
 */
class UserDetail extends AbstractComplexType
{
    const FIELDS = [
        'UserId' => '',
        'Password' => '',
        'UniqueUserId' => '',
    ];
}

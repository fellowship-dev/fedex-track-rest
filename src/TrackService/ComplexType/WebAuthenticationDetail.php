<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property WebAuthenticationCredential $ParentCredential
 * @property WebAuthenticationCredential $UserCredential
 */
class WebAuthenticationDetail extends AbstractComplexType
{
    const FIELDS = [
        'ParentCredential' => 'WebAuthenticationCredential',
        'UserCredential' => 'WebAuthenticationCredential',
    ];
}

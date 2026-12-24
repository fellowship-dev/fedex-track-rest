<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Key
 * @property string $Password
 */
class WebAuthenticationCredential extends AbstractComplexType
{
    const FIELDS = [
        'Key' => '',
        'Password' => '',
    ];

    /**
     * Keeps the credentials out of var_dump() and print_r().
     */
    public function __debugInfo(): array
    {
        return array_fill_keys(array_keys($this->values), '***');
    }
}

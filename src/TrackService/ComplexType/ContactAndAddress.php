<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property Contact $Contact
 * @property Address $Address
 */
class ContactAndAddress extends AbstractComplexType
{
    const FIELDS = [
        'Contact' => 'Contact',
        'Address' => 'Address',
    ];
}

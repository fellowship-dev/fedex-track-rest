<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $PersonName
 * @property string $Title
 * @property string $CompanyName
 * @property string $PhoneNumber
 * @property string $PhoneExtension
 * @property string $TollFreePhoneNumber
 * @property string $PagerNumber
 * @property string $FaxNumber
 * @property string $EMailAddress
 */
class Contact extends AbstractComplexType
{
    const FIELDS = [
        'PersonName' => '',
        'Title' => '',
        'CompanyName' => '',
        'PhoneNumber' => '',
        'PhoneExtension' => '',
        'TollFreePhoneNumber' => '',
        'PagerNumber' => '',
        'FaxNumber' => '',
        'EMailAddress' => '',
    ];
}

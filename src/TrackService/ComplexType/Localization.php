<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $LanguageCode
 * @property string $LocaleCode
 */
class Localization extends AbstractComplexType
{
    const FIELDS = [
        'LanguageCode' => '',
        'LocaleCode' => '',
    ];
}

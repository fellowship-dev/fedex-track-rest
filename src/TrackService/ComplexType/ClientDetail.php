<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $AccountNumber
 * @property string $MeterNumber
 * @property string $SoftwareId
 * @property string $SoftwareRelease
 * @property string $IntegratorId
 * @property string $Region
 * @property Localization $Localization
 */
class ClientDetail extends AbstractComplexType
{
    const FIELDS = [
        'AccountNumber' => '',
        'MeterNumber' => '',
        'SoftwareId' => '',
        'SoftwareRelease' => '',
        'IntegratorId' => '',
        'Region' => '',
        'Localization' => 'Localization',
    ];
}

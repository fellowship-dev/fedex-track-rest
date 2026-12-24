<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property TrackPackageIdentifier $PackageIdentifier
 * @property string $TrackingNumberUniqueIdentifier
 * @property string $CarrierCode
 */
class TrackOtherIdentifierDetail extends AbstractComplexType
{
    const FIELDS = [
        'PackageIdentifier' => 'TrackPackageIdentifier',
        'TrackingNumberUniqueIdentifier' => '',
        'CarrierCode' => '',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $CustomerTransactionId
 * @property Localization $Localization
 */
class TransactionDetail extends AbstractComplexType
{
    const FIELDS = [
        'CustomerTransactionId' => '',
        'Localization' => 'Localization',
    ];
}

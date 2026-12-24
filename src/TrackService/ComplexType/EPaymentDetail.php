<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $Id
 * @property string $EPaymentProcessor
 * @property string $EPaymentMode
 * @property string $MaskedCreditCard
 * @property string $CreditCardExpirationDate
 * @property Money $Amount
 */
class EPaymentDetail extends AbstractComplexType
{
    const FIELDS = [
        'Id' => '',
        'EPaymentProcessor' => '',
        'EPaymentMode' => '',
        'MaskedCreditCard' => '',
        'CreditCardExpirationDate' => '',
        'Amount' => 'Money',
    ];
}

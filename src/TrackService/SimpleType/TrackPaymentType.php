<?php

namespace EonFoundry\FedEx\TrackService\SimpleType;

use EonFoundry\FedEx\AbstractSimpleType;

class TrackPaymentType extends AbstractSimpleType
{
    const _CASH_OR_CHECK_AT_DESTINATION = 'CASH_OR_CHECK_AT_DESTINATION';
    const _CASH_OR_CHECK_AT_ORIGIN = 'CASH_OR_CHECK_AT_ORIGIN';
    const _CREDIT_CARD_AT_DESTINATION = 'CREDIT_CARD_AT_DESTINATION';
    const _CREDIT_CARD_AT_ORIGIN = 'CREDIT_CARD_AT_ORIGIN';
    const _OTHER = 'OTHER';
    const _RECIPIENT_ACCOUNT = 'RECIPIENT_ACCOUNT';
    const _SHIPPER_ACCOUNT = 'SHIPPER_ACCOUNT';
    const _THIRD_PARTY_ACCOUNT = 'THIRD_PARTY_ACCOUNT';
}

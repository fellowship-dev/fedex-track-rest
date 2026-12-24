<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property WebAuthenticationDetail $WebAuthenticationDetail
 * @property ClientDetail $ClientDetail
 * @property UserDetail $UserDetail
 * @property TransactionDetail $TransactionDetail
 * @property VersionId $Version
 * @property TrackSelectionDetail[] $SelectionDetails
 * @property int $TransactionTimeOutValueInMilliseconds
 * @property string[]|null $ProcessingOptions
 */
class TrackRequest extends AbstractComplexType
{
    const FIELDS = [
        'WebAuthenticationDetail' => 'WebAuthenticationDetail',
        'ClientDetail' => 'ClientDetail',
        'UserDetail' => 'UserDetail',
        'TransactionDetail' => 'TransactionDetail',
        'Version' => 'VersionId',
        'SelectionDetails' => 'TrackSelectionDetail[]',
        'TransactionTimeOutValueInMilliseconds' => '',
        'ProcessingOptions' => 'string[]',
    ];
}

<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $HighestSeverity
 * @property Notification[] $Notifications
 * @property TransactionDetail $TransactionDetail
 * @property VersionId $Version
 * @property CompletedTrackDetail[] $CompletedTrackDetails
 */
class TrackReply extends AbstractComplexType
{
    const FIELDS = [
        'HighestSeverity' => '',
        'Notifications' => 'Notification[]',
        'TransactionDetail' => 'TransactionDetail',
        'Version' => 'VersionId',
        'CompletedTrackDetails' => 'CompletedTrackDetail[]',
    ];
}

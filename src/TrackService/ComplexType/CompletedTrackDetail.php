<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property string $HighestSeverity
 * @property Notification[] $Notifications
 * @property bool $DuplicateWaybill
 * @property bool $MoreData
 * @property string $PagingToken
 * @property int $TrackDetailsCount
 * @property TrackDetail[] $TrackDetails
 */
class CompletedTrackDetail extends AbstractComplexType
{
    const FIELDS = [
        'HighestSeverity' => '',
        'Notifications' => 'Notification[]',
        'DuplicateWaybill' => '',
        'MoreData' => '',
        'PagingToken' => '',
        'TrackDetailsCount' => '',
        'TrackDetails' => 'TrackDetail[]',
    ];
}

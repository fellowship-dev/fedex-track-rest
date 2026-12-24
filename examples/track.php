<?php

// FEDEX_API_KEY=... FEDEX_SECRET_KEY=... php examples/track.php 123456789012 [--production]
// Without --production it asks the FedEx sandbox, which answers with test data.

require __DIR__ . '/../vendor/autoload.php';

use EonFoundry\FedEx\TrackService\ComplexType;
use EonFoundry\FedEx\TrackService\Request;
use EonFoundry\FedEx\TrackService\SimpleType;

$numbers = array_values(array_diff(array_slice($argv, 1), ['--production']));

$trackRequest = new ComplexType\TrackRequest();
$trackRequest->WebAuthenticationDetail->UserCredential->Key = getenv('FEDEX_API_KEY');
$trackRequest->WebAuthenticationDetail->UserCredential->Password = getenv('FEDEX_SECRET_KEY');
$trackRequest->ProcessingOptions = [SimpleType\TrackRequestProcessingOptionType::_INCLUDE_DETAILED_SCANS];
$selections = [];
foreach ($numbers as $number) {
    $selection = new ComplexType\TrackSelectionDetail();
    $selection->PackageIdentifier->Value = $number;
    $selection->PackageIdentifier->Type = SimpleType\TrackIdentifierType::_TRACKING_NUMBER_OR_DOORTAG;
    $selections[] = $selection;
}
$trackRequest->SelectionDetails = $selections;

$request = new Request();
if (in_array('--production', $argv, true)) {
    $request->getSoapClient()->__setLocation(Request::PRODUCTION_URL);
}
$reply = $request->getTrackReply($trackRequest);

foreach ($reply->Notifications as $notification) {
    echo $notification->Severity, ' ', $notification->Message, PHP_EOL;
}
foreach ((array) $reply->CompletedTrackDetails as $completed) {
    foreach ((array) $completed->TrackDetails as $detail) {
        echo PHP_EOL, $detail->TrackingNumber, '  ';
        echo $detail->StatusDetail->Description ?? $detail->Notification->Message, PHP_EOL;
        foreach ((array) $detail->Events as $event) {
            echo '  ', $event->Timestamp, '  ', $event->EventDescription, '  ', $event->Address->City, PHP_EOL;
        }
    }
}

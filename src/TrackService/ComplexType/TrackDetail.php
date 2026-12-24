<?php

namespace EonFoundry\FedEx\TrackService\ComplexType;

use EonFoundry\FedEx\AbstractComplexType;

/**
 * @property Notification $Notification
 * @property string $TrackingNumber
 * @property StringBarcode $Barcode
 * @property string $TrackingNumberUniqueIdentifier
 * @property TrackStatusDetail $StatusDetail
 * @property TrackInformationNoteDetail[] $InformationNotes
 * @property CustomerExceptionRequestDetail[] $CustomerExceptionRequests
 * @property TrackReconciliation $Reconciliation
 * @property string $ServiceCommitMessage
 * @property string $DestinationServiceArea
 * @property string $DestinationServiceAreaDescription
 * @property string $CarrierCode
 * @property string $OperatingCompany
 * @property string $OperatingCompanyOrCarrierDescription
 * @property string $CartageAgentCompanyName
 * @property ContactAndAddress $ProductionLocationContactAndAddress
 * @property TrackOtherIdentifierDetail[] $OtherIdentifiers
 * @property string $FormId
 * @property TrackServiceDescriptionDetail $Service
 * @property Weight $PackageWeight
 * @property Dimensions $PackageDimensions
 * @property Weight $PackageDimensionalWeight
 * @property Weight $ShipmentWeight
 * @property TrackPackagingDescriptionDetail $Packaging
 * @property string $PhysicalPackagingType
 * @property int $PackageSequenceNumber
 * @property int $PackageCount
 * @property int $ShipmentContentPieceCount
 * @property int $PackageContentPieceCount
 * @property string $CreatorSoftwareId
 * @property TrackChargeDetail[] $Charges
 * @property string $NickName
 * @property string $Notes
 * @property string[] $Attributes
 * @property ContentRecord[] $ShipmentContents
 * @property string|string[] $PackageContents
 * @property string $ClearanceLocationCode
 * @property string $ClearanceBrokerage
 * @property Commodity[] $Commodities
 * @property TrackReturnDetail $ReturnDetail
 * @property CustomsOptionDetail[] $CustomsOptionDetails
 * @property TrackAdvanceNotificationDetail $AdvanceNotificationDetail
 * @property TrackSpecialHandling[] $SpecialHandlings
 * @property TrackPayment[] $Payments
 * @property EPaymentDetail $EPayment
 * @property Contact $Shipper
 * @property string $PossessionStatus
 * @property Address $ShipperAddress
 * @property Address $OriginLocationAddress
 * @property string $OriginStationId
 * @property TrackingDateOrTimestamp[] $DatesOrTimes
 * @property Distance $TotalTransitDistance
 * @property Distance $DistanceToDestination
 * @property TrackSpecialInstruction[] $SpecialInstructions
 * @property Contact $Recipient
 * @property Address $LastUpdatedDestinationAddress
 * @property Address $DestinationAddress
 * @property Contact $HoldAtLocationContact
 * @property Address $HoldAtLocationAddress
 * @property string $DestinationStationId
 * @property Address $DestinationLocationAddress
 * @property string $DestinationLocationType
 * @property string $DestinationLocationTimeZoneOffset
 * @property Address $ActualDeliveryAddress
 * @property string $OfficeOrderDeliveryMethod
 * @property string $DeliveryLocationType
 * @property string $DeliveryLocationDescription
 * @property int $DeliveryAttempts
 * @property string $DeliverySignatureName
 * @property PieceCountVerificationDetail[] $PieceCountVerificationDetails
 * @property int $TotalUniqueAddressCountInConsolidation
 * @property AvailableImagesDetail[] $AvailableImages
 * @property SignatureImageDetail $Signature
 * @property string[] $NotificationEventsAvailable
 * @property TrackSplitShipmentPart[] $SplitShipmentParts
 * @property DeliveryOptionEligibilityDetail[] $DeliveryOptionEligibilityDetails
 * @property TrackEvent[] $Events
 */
class TrackDetail extends AbstractComplexType
{
    const FIELDS = [
        'Notification' => 'Notification',
        'TrackingNumber' => '',
        'Barcode' => 'StringBarcode',
        'TrackingNumberUniqueIdentifier' => '',
        'StatusDetail' => 'TrackStatusDetail',
        'InformationNotes' => 'TrackInformationNoteDetail[]',
        'CustomerExceptionRequests' => 'CustomerExceptionRequestDetail[]',
        'Reconciliation' => 'TrackReconciliation',
        'ServiceCommitMessage' => '',
        'DestinationServiceArea' => '',
        'DestinationServiceAreaDescription' => '',
        'CarrierCode' => '',
        'OperatingCompany' => '',
        'OperatingCompanyOrCarrierDescription' => '',
        'CartageAgentCompanyName' => '',
        'ProductionLocationContactAndAddress' => 'ContactAndAddress',
        'OtherIdentifiers' => 'TrackOtherIdentifierDetail[]',
        'FormId' => '',
        'Service' => 'TrackServiceDescriptionDetail',
        'PackageWeight' => 'Weight',
        'PackageDimensions' => 'Dimensions',
        'PackageDimensionalWeight' => 'Weight',
        'ShipmentWeight' => 'Weight',
        'Packaging' => 'TrackPackagingDescriptionDetail',
        'PhysicalPackagingType' => '',
        'PackageSequenceNumber' => '',
        'PackageCount' => '',
        'ShipmentContentPieceCount' => '',
        'PackageContentPieceCount' => '',
        'CreatorSoftwareId' => '',
        'Charges' => 'TrackChargeDetail[]',
        'NickName' => '',
        'Notes' => '',
        'Attributes' => 'string[]',
        'ShipmentContents' => 'ContentRecord[]',
        'PackageContents' => '',
        'ClearanceLocationCode' => '',
        'ClearanceBrokerage' => '',
        'Commodities' => 'Commodity[]',
        'ReturnDetail' => 'TrackReturnDetail',
        'CustomsOptionDetails' => 'CustomsOptionDetail[]',
        'AdvanceNotificationDetail' => 'TrackAdvanceNotificationDetail',
        'SpecialHandlings' => 'TrackSpecialHandling[]',
        'Payments' => 'TrackPayment[]',
        'EPayment' => 'EPaymentDetail',
        'Shipper' => 'Contact',
        'PossessionStatus' => '',
        'ShipperAddress' => 'Address',
        'OriginLocationAddress' => 'Address',
        'OriginStationId' => '',
        'DatesOrTimes' => 'TrackingDateOrTimestamp[]',
        'TotalTransitDistance' => 'Distance',
        'DistanceToDestination' => 'Distance',
        'SpecialInstructions' => 'TrackSpecialInstruction[]',
        'Recipient' => 'Contact',
        'LastUpdatedDestinationAddress' => 'Address',
        'DestinationAddress' => 'Address',
        'HoldAtLocationContact' => 'Contact',
        'HoldAtLocationAddress' => 'Address',
        'DestinationStationId' => '',
        'DestinationLocationAddress' => 'Address',
        'DestinationLocationType' => '',
        'DestinationLocationTimeZoneOffset' => '',
        'ActualDeliveryAddress' => 'Address',
        'OfficeOrderDeliveryMethod' => '',
        'DeliveryLocationType' => '',
        'DeliveryLocationDescription' => '',
        'DeliveryAttempts' => '',
        'DeliverySignatureName' => '',
        'PieceCountVerificationDetails' => 'PieceCountVerificationDetail[]',
        'TotalUniqueAddressCountInConsolidation' => '',
        'AvailableImages' => 'AvailableImagesDetail[]',
        'Signature' => 'SignatureImageDetail',
        'NotificationEventsAvailable' => 'string[]',
        'SplitShipmentParts' => 'TrackSplitShipmentPart[]',
        'DeliveryOptionEligibilityDetails' => 'DeliveryOptionEligibilityDetail[]',
        'Events' => 'TrackEvent[]',
    ];
}

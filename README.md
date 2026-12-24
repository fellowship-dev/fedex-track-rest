# fedex-track-rest

FedEx tracking for PHP code written for [jeremy-dunn/php-fedex-api-wrapper](https://github.com/JeremyDunn/php-fedex-api-wrapper), which is abandoned. The request and reply objects keep their names and properties. Underneath, the call goes to the FedEx Track API (REST, OAuth) instead of SOAP.

Not affiliated with, endorsed by or supported by FedEx. FedEx is a trademark of its owner.

## What stops when

| Date | What | Source |
|---|---|---|
| December 31, 2026 | The test environment of the FedEx Web Services closes ("at the end of December 2026") | [FedEx, November 16, 2026](https://developer.fedex.com/api/en-us/announcements/fedex_web_services_migrate_Nov16.html) |
| **February 1, 2027** | **SOAP tracking is disabled** (Track WSDL) | same announcement |

The announcement gives no date for SOAP rates and labels. This package can be installed next to the old one, so those calls stay as they are.

## Install

Needs PHP 7.4 or newer with curl and json. `ext-soap` is not needed. The package is not on Packagist yet, so point Composer to a copy of this repository:

```sh
composer config repositories.fedex-track-rest path ./packages/fedex-track-rest
composer require eonfoundry/fedex-track-rest:@dev
```

Then create a project with the Track API in the [FedEx Developer Portal](https://developer.fedex.com/). The old web service key and password do not work here. You need the API key and the secret key of the project.

## Before and after

Before:

```php
use FedEx\TrackService\{ComplexType, Request};

$track = new ComplexType\TrackRequest();
$track->WebAuthenticationDetail->UserCredential->Key = FEDEX_KEY;
$track->WebAuthenticationDetail->UserCredential->Password = FEDEX_PASSWORD;
$track->SelectionDetails = [new ComplexType\TrackSelectionDetail()];
$track->SelectionDetails[0]->PackageIdentifier->Value = $number;
$request = new Request();
$request->getSoapClient()->__setLocation(Request::PRODUCTION_URL);
echo $request->getTrackReply($track)->CompletedTrackDetails[0]->TrackDetails[0]->StatusDetail->Description;
```

The account, the meter number and the version, which the old service also needs, are left out here. Those lines can stay.

After: another namespace and other credentials. The rest stays.

```php
use EonFoundry\FedEx\TrackService\{ComplexType, Request};

$track = new ComplexType\TrackRequest();
$track->WebAuthenticationDetail->UserCredential->Key = FEDEX_API_KEY;
$track->WebAuthenticationDetail->UserCredential->Password = FEDEX_SECRET_KEY;
$track->SelectionDetails = [new ComplexType\TrackSelectionDetail()];
$track->SelectionDetails[0]->PackageIdentifier->Value = $number;
$request = new Request();
$request->getSoapClient()->__setLocation(Request::PRODUCTION_URL);
echo $request->getTrackReply($track)->CompletedTrackDetails[0]->TrackDetails[0]->StatusDetail->Description;
```

As before, a request goes to the test environment until you set `PRODUCTION_URL`. The sandbox answers with test data, so do not forget that line. Old `ws.fedex.com` addresses are translated.

`getTrackReply($track, true)` still returns plain objects in the form `\SoapClient` gave them, where a list with one entry is that entry itself.

**Compare before you switch.** Until February 1 both packages can ask for the same parcels in production. Run them side by side on your own tracking numbers and compare the fields your code reads.

## What to check in your code

- **Codes.** Values come as the Track API sends them. Error codes are now texts such as `TRACKING.TRACKINGNUMBER.NOTFOUND`. Check every comparison with an error code, a service type or a status code.
- **Errors.** What FedEx reports, wrong credentials included, is in `HighestSeverity` and `Notifications`. An error of one parcel is in `TrackDetails[0]->Notification`. No connection or an unreadable answer throws `EonFoundry\FedEx\Exception\TransportException`. Code that catches only `\SoapFault` must catch that instead.
- **Status time.** The Track API has no counterpart to `StatusDetail->CreationTime`. It is taken from the latest scan with the same code and is empty if there is none. For the delivery date, read `ACTUAL_DELIVERY` in `DatesOrTimes`.
- **Time zones.** Dates and times are passed on as FedEx sends them. Some have an offset, others have none. In published answers `SHIP` is a day at midnight with `+00:00`: use the date as it stands, because converting it to an American time zone gives the day before.
- **Units.** FedEx can list a weight or size in several units, in varying order. You get the first one, so read `Units` before you use a value. In published answers it is sometimes KG and sometimes LB.
- **Signature.** `DeliverySignatureName` is the name of the person who signed. If FedEx sends none, it is the name of the person who received the parcel.
- **Constants.** `ServiceType`, `PackagingType`, `TrackSpecialHandlingType` and the `Nafta...` classes are gone. The old library carried them, but its tracking service did not use them. Compare with the texts instead.
- **Order.** Results come in the order of your request. If FedEx leaves a number out, its place holds an error with the code `NO.RESULT`.
- **Limits.** FedEx accepts up to 30 tracking numbers per request. This package does not split longer lists. If you exceed a [quota or rate limit](https://developer.fedex.com/api/en-us/guides/ratelimits.html), FedEx answers with HTTP 429. The package does not wait or try again.
- **Language.** Set `LanguageCode` and `LocaleCode` together, for example `es` and `MX`. Without them the answer is in `en_US`.
- **Your own `\SoapClient`.** The constructor no longer takes one. Pass a `Transport` to use your own HTTP client.

## Tokens and secrets

An OAuth token lasts an hour and FedEx [limits how often](https://developer.fedex.com/api/en-us/guides/ratelimits.html) an address may ask for one. The package reuses a token within a PHP process. On a busy site, share it between processes: implement the three methods of [`TokenStore`](src/Rest/TokenStore.php) on a private cache and pass it as the second argument of `Request`.

The package writes no logs and no files. Its exception messages, `__getLastRequest()` and `__getLastResponse()` contain no key, secret or token, and `var_dump()` of a request shows `***` in their place. Answers do contain names and addresses of recipients.

Stack traces are different. PHP 8.2 and newer hide the credentials there, but in your own `Transport` or `TokenStore` you must mark the parameters with `#[\SensitiveParameter]` yourself. Older versions can show arguments in a trace unless `zend.exception_ignore_args` is on, so turn it on if you log traces or send them to an error tracker.

## Not covered

- FedEx Authenticated Delivery shipments. The Track API refuses them with `TRACKING.AUTHENTICATEDDELIVERY.ERROR`
- Rates, labels, pickups and every other FedEx service
- Tracking by reference, order number, invoice or transportation control number, and multiple-piece lookup by master number (`STANDARD_MPS`). These throw `UnsupportedRequestException` and nothing is sent
- Proof of delivery documents and email notifications (`getGetTrackingDocumentsReply()`, `getSendNotificationsReply()`): same exception
- Integrator accounts with `ParentCredential`: same exception
- Ignored in a request: account and meter number, `ShipmentAccountNumber`, `SecureSpodAccount`, `Destination`, `OperatingCompany`, `PagingDetail`, timeouts
- Always empty, because the Track API does not document them: `Charges`, `Payments`, `Commodities`, `Signature`, `Attributes`, `CustomsOptionDetails` and a few more
- Only in `__getLastResponse()`: delivery time windows, consolidations, declared value, further units of weight and size, and other fields the old reply had no place for

## Tests

```sh
composer install
vendor/bin/phpunit
```

The tests make no network calls. Their [fixtures](tests/fixtures/README.md) quote the examples of the FedEx documentation. Published answers of the live service differ from it in two field names (`values` and `possessionStatus`), and the package reads both forms. It has not been tested with a FedEx account yet.

## Prefer to hand it over?

[Eon Foundry](https://eonfoundry.dev) does the migration for you.

## License

[MIT](LICENSE). The class and property names follow [php-fedex-api-wrapper](https://github.com/JeremyDunn/php-fedex-api-wrapper) by Jeremy Dunn, whose composer.json declares the MIT license.

# Avalara\SDK\TariffSearchApi

All URIs are relative to https://trade.api.sbx.avalara.com.

Method | HTTP request | Description
------------- | ------------- | -------------
[**searchTariffs()**](TariffSearchApi.md#searchTariffs) | **POST** /api/v1/trade/tariff-search | Get a product&#39;s duty rates, restrictions and trade-remedy orders by effective date


## `searchTariffs()`

```php
searchTariffs($tariff_search_request, $x_correlation_id, $x_avalara_client): \Avalara\SDK\Model\CrossBorder\V1\TariffSnapshot[]
```

Get a product's duty rates, restrictions and trade-remedy orders by effective date

**Returns dated tariff snapshots for one product: duty rates, restrictions and trade-remedy orders, dated across a window.** It is not a landed-cost calculation, since no value or quantity is involved. Use `POST /calculations` for amounts.  Given a lane and a tariff code, each snapshot gives the MFN rate, any punitive duties (IEEPA, Section 122, Section 232, Section 301) with the exemptions evaluated against your claims, preferential (FTA) rates, countervailing and anti-dumping duty orders, and import restrictions including PGA requirements. `effectiveRate` gives the total as one fraction where a single fraction describes it; otherwise `effectiveRateFormula` states it.  Send `startDate` and `endDate` to see how the duty changes over a window. The response is in date order: the first snapshot is the one in effect on `startDate`, followed by one for each later date in the window on which the tariff engine reports a change. It is not one snapshot per day, so a window with no change returns a single snapshot. Without `startDate` the window starts today; without `endDate` it runs through today. Omit both for a single snapshot at today's rates. The response is always an array, even when it holds one snapshot.  Every input rule is checked by the tariff engine, and `detail` always states the rule that was broken:  - `400 invalidRequest` for a malformed request: a missing required field, a value that is too   long or in the wrong format (including a date that is not `YYYY-MM-DD`), an `endDate`   before `startDate`, an unknown `shipmentType`, or a `section232Parameters` that is not an   object. - `422 unknownCountry` for a country code that is not recognised. - `422 unknownHsCode` for an `hsCode` that is not in the destination's schedule. - `422 unsupportedRoute` for a well-formed request the lane cannot answer: `postal` outside   the US, or an `ftaName` that matches none of the product's FTA rates.  Requires tariff search access on the caller's account, which is separate from access to `POST /calculations`. Without it, the call is `403 forbidden`.  Stateless compute: nothing is created or persisted and there is no resource URI, so the response carries **no `Location` header**. See *Stateless* in the introduction.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure HTTP OAUTH2 Access Token and other config options
$config = new \Avalara\SDK\Configuration()
              ->setBearerToken('YOUR_JWT_ACCESS_TOKEN')
              ->setAppName('YOUR_APP_NAME')
              ->setEnvironment('sandbox')
              ->setMachineName('YOUR_MACHINE_NAME')
              ->setAppVersion('YOUR_APP_VERSION');

$client = new \Avalara\SDK\ApiClient($config);

$apiInstance = new Avalara\SDK\Api\TariffSearchApi($client);

$tariff_search_request = {"shipFrom":"VN","destinationCountry":"MY","countryOfOrigin":"VN","hsCode":"7210702900","title":"Coated steel sheet"}; // \Avalara\SDK\Model\CrossBorder\V1\TariffSearchRequest
$x_correlation_id = 6b1f2e40-9c3a-4d55-8a21-0f7c9b2d1e88; // string | Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the `X-Correlation-ID` response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended.
$x_avalara_client = AcmeCommerce; 3.2.0; AvalaraNetClient; 24.1.0; ACME-WEB-01; // string | Optional caller identification, used for support diagnostics and usage analytics.  Convention is `AppName; AppVersion; Adapter; AdapterVersion; MachineName` — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result.

try {
    $result = $apiInstance->searchTariffs($tariff_search_request, $x_correlation_id, $x_avalara_client);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TariffSearchApi->searchTariffs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **tariff_search_request** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchRequest**](../Model/TariffSearchRequest.md)|  |
 **x_correlation_id** | **string**| Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the &#x60;X-Correlation-ID&#x60; response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended. | [optional]
 **x_avalara_client** | **string**| Optional caller identification, used for support diagnostics and usage analytics.  Convention is &#x60;AppName; AppVersion; Adapter; AdapterVersion; MachineName&#x60; — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result. | [optional]

### Return type

[**\Avalara\SDK\Model\CrossBorder\V1\TariffSnapshot[]**](../Model/TariffSnapshot.md)

### Authorization

[licenseKey](../../../README.md#licenseKey), [bearerAuth](../../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../../README.md#endpoints)
[[Back to Model list]](../../../README.md#models)
[[Back to README]](../../../README.md)

# Avalara\SDK\DutiesAndTaxesApi

All URIs are relative to https://trade.api.sbx.avalara.com.

Method | HTTP request | Description
------------- | ------------- | -------------
[**calculateLandedCost()**](DutiesAndTaxesApi.md#calculateLandedCost) | **POST** /api/v1/trade/calculations | Calculate duty, tax, and fees


## `calculateLandedCost()`

```php
calculateLandedCost($calculation_request, $x_correlation_id, $x_avalara_client): \Avalara\SDK\Model\CrossBorder\V1\CalculationResponse
```

Calculate duty, tax, and fees

Calculates the import duty, tax, and fees for a shipment, so you can show or collect the landed cost before the goods ship. Charges are returned per line and, for charges assessed once per shipment, at the shipment level.  **Note:** `countryOfOrigin` (COO) is optional on each item, but for the most accurate tariff calculation, provide it. The duty rate, preferential (FTA) eligibility, and antidumping exposure are all resolved against it; a line without it is priced with none of those origin-specific rates.  ## Gifts  Set `natureType` to `31` when the shipment is a gift: goods sent without payment. The destination's gift relief then decides the result, from the shipment's total goods value (`unitValue × quantity` over all items; shipping, handling, and insurance excluded) and each line's HS code.  | Gift | Result | |---|---| | Within the destination's gift limit | Duty and tax components are returned with `amount` `0.00`. Fees are still charged. | | Above the limit | Depends on the destination: duty relieved on some items, duty waived but tax charged, only the value above the limit charged, or the standard calculation. | | Contains goods the destination excludes from gift relief, such as alcohol or tobacco | No relief: the standard calculation. | | Destination without gift relief | The standard calculation. |  `additionalInfo` in the response gives the reason as a code, a colon, and a sentence, for example `GIFT_EXEMPT_US: No duties or taxes calculated because the gift is within the US limit of 100 USD.` Read the code; the sentence is display text.  A gift to `US` is quoted duty only, with no state sales tax; `destinationRegion` is still required. Any other `natureType`, or none, gives the standard calculation and no `additionalInfo`. Declare a shipment the recipient paid for as a sale (for example `11`), never as a gift.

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

$apiInstance = new Avalara\SDK\Api\DutiesAndTaxesApi($client);

$calculation_request = {"destinationCountry":"GB","shipFrom":"CN","currency":"USD","shippingCost":"6.00","handlingCost":"2.00","insuranceCost":"1.50","items":[{"hsCode":"610442","quantity":2,"unitValue":"20.00","countryOfOrigin":"CN","commodity":{"title":"Cotton dress","description":"Women's sleeveless knee-length dress, 95% cotton, knitted jersey"}}]}; // \Avalara\SDK\Model\CrossBorder\V1\CalculationRequest
$x_correlation_id = 6b1f2e40-9c3a-4d55-8a21-0f7c9b2d1e88; // string | Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the `X-Correlation-ID` response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended.
$x_avalara_client = AcmeCommerce; 3.2.0; AvalaraNetClient; 24.1.0; ACME-WEB-01; // string | Optional caller identification, used for support diagnostics and usage analytics.  Convention is `AppName; AppVersion; Adapter; AdapterVersion; MachineName` — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result.

try {
    $result = $apiInstance->calculateLandedCost($calculation_request, $x_correlation_id, $x_avalara_client);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DutiesAndTaxesApi->calculateLandedCost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **calculation_request** | [**\Avalara\SDK\Model\CrossBorder\V1\CalculationRequest**](../Model/CalculationRequest.md)|  |
 **x_correlation_id** | **string**| Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the &#x60;X-Correlation-ID&#x60; response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended. | [optional]
 **x_avalara_client** | **string**| Optional caller identification, used for support diagnostics and usage analytics.  Convention is &#x60;AppName; AppVersion; Adapter; AdapterVersion; MachineName&#x60; — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result. | [optional]

### Return type

[**\Avalara\SDK\Model\CrossBorder\V1\CalculationResponse**](../Model/CalculationResponse.md)

### Authorization

[licenseKey](../../../README.md#licenseKey), [bearerAuth](../../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../../README.md#endpoints)
[[Back to Model list]](../../../README.md#models)
[[Back to README]](../../../README.md)

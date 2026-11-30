# Avalara\SDK\WeightEstimatesApi

All URIs are relative to https://trade.api.sbx.avalara.com.

Method | HTTP request | Description
------------- | ------------- | -------------
[**predictWeight()**](WeightEstimatesApi.md#predictWeight) | **POST** /api/v1/trade/weight-predictions | Estimate a weight range for a product


## `predictWeight()`

```php
predictWeight($weight_prediction_request, $x_correlation_id, $x_avalara_client): \Avalara\SDK\Model\CrossBorder\V1\WeightPredictionResponse
```

Estimate a weight range for a product

Estimates the net weight range of a product from its description. Use it to fill `items[].weight` on `/api/v1/trade/calculations` when your catalogue has no weights; replace it with a measured weight before filing a declaration.  **Units and precision.** The estimate is always computed in **kilograms (kg)** and then converted to the `unit` you request (`g` = kg × 1000). `unit` changes only how the range is expressed, never the estimate itself. Estimates come from coarse, log-spaced weight bands, each roughly 2.7× wider than the one below, so treat the result as a range rather than a point value. The model is calibrated for parcel-sized goods up to about 30 kg; estimates for heavier goods are unreliable.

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

$apiInstance = new Avalara\SDK\Api\WeightEstimatesApi($client);

$weight_prediction_request = new \Avalara\SDK\Model\CrossBorder\V1\WeightPredictionRequest(); // \Avalara\SDK\Model\CrossBorder\V1\WeightPredictionRequest
$x_correlation_id = 6b1f2e40-9c3a-4d55-8a21-0f7c9b2d1e88; // string | Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the `X-Correlation-ID` response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended.
$x_avalara_client = AcmeCommerce; 3.2.0; AvalaraNetClient; 24.1.0; ACME-WEB-01; // string | Optional caller identification, used for support diagnostics and usage analytics.  Convention is `AppName; AppVersion; Adapter; AdapterVersion; MachineName` — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result.

try {
    $result = $apiInstance->predictWeight($weight_prediction_request, $x_correlation_id, $x_avalara_client);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WeightEstimatesApi->predictWeight: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **weight_prediction_request** | [**\Avalara\SDK\Model\CrossBorder\V1\WeightPredictionRequest**](../Model/WeightPredictionRequest.md)|  |
 **x_correlation_id** | **string**| Optional client-supplied identifier used to trace a single logical operation across systems.  When supplied, the value is propagated unchanged to every Avalara service involved in servicing the call and returned unchanged in the &#x60;X-Correlation-ID&#x60; response header. When omitted, the server generates one and propagates that instead — so a correlation id is always present and always returned.  Opaque to the server: it does not affect routing, caching, or the computed result, and it carries no idempotency guarantee. Reusing a value across unrelated calls is permitted but makes tracing ambiguous. A UUID is recommended. | [optional]
 **x_avalara_client** | **string**| Optional caller identification, used for support diagnostics and usage analytics.  Convention is &#x60;AppName; AppVersion; Adapter; AdapterVersion; MachineName&#x60; — any component may be omitted. Purely informational: it does not affect authentication, routing, or the computed result. | [optional]

### Return type

[**\Avalara\SDK\Model\CrossBorder\V1\WeightPredictionResponse**](../Model/WeightPredictionResponse.md)

### Authorization

[licenseKey](../../../README.md#licenseKey), [bearerAuth](../../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../../README.md#endpoints)
[[Back to Model list]](../../../README.md#models)
[[Back to README]](../../../README.md)

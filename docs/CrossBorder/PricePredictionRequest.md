# # PricePredictionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**commodity** | [**\Avalara\SDK\Model\CrossBorder\V1\Commodity**](Commodity.md) |  |
**destination_country** | **string** | ISO 3166-1 alpha-2. | [optional]
**currency** | **string** | ISO 4217. Defaults to &#x60;USD&#x60; when omitted. | [optional] [default to 'USD']
**max_predictions** | **int** | How many of the model&#39;s candidate estimates the range is built from.  Unlike &#x60;/coo-predictions&#x60;, this does not lengthen a list — the response is a range either way. Raising it widens the span to cover the alternatives the model also considered; lowering it narrows towards its single best answer, and at &#x60;1&#x60; the range collapses to a point where &#x60;min&#x60; equals &#x60;max&#x60;.  Expect wide ranges at the default: each extra candidate can widen the range several times over. For a narrower range, lower &#x60;maxPredictions&#x60;. | [optional] [default to 3]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

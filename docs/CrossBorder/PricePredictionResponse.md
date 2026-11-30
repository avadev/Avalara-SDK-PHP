# # PricePredictionResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**currency** | **string** | ISO 4217. Defaults to &#x60;USD&#x60; when omitted. | [default to 'USD']
**basis** | **string** | Not a transaction value. Must not be used as a declared value on a customs entry. |
**unit** | **string** | What the range is priced per — an item, a pack, or a kilogram. | [optional] [default to 'perItem']
**price_range** | [**\Avalara\SDK\Model\CrossBorder\V1\PriceRange**](PriceRange.md) |  |
**confidence** | **float** | A value from &#x60;0&#x60; to &#x60;1&#x60; inclusive, always returned to 2 decimal places.  Ranked and comparable within a single response, but not a calibrated probability: values do not sum to 1 and should not be treated as likelihoods. | [optional]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

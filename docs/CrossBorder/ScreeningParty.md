# # ScreeningParty

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The party&#39;s name as it should be matched. For &#x60;person&#x60;, the full name; for &#x60;org&#x60;, the registered or trading name. |
**party_type** | **string** | Selects which list records the party is matched against. Screening an organisation as a &#x60;person&#x60;, or the reverse, degrades matching in both directions. |
**country** | **string** | ISO 3166-1 alpha-2. | [optional]
**addresses** | [**\Avalara\SDK\Model\CrossBorder\V1\ScreeningAddress[]**](ScreeningAddress.md) | Optional. Known addresses for this party. Supplying the same address on both a &#x60;person&#x60; and an &#x60;org&#x60; party is normal and expected — it is how a named individual at a named company is expressed. | [optional]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

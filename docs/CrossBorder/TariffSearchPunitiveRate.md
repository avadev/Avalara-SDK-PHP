# # TariffSearchPunitiveRate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**rate** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchRate**](TariffSearchRate.md) |  | [optional]
**applies_under_deminimis** | **bool** |  | [optional]
**hs_code99** | **string** | The Chapter 99 code for this punitive duty. | [optional]
**rate_label** | **string** |  | [optional]
**description** | **string** |  | [optional]
**applicability** | **string** | The duty types this punitive rate applies to. | [optional]
**calculation_method** | **string** |  | [optional]
**stackable** | **bool** | Applied on top of all other duty components. | [optional]
**tax_on_tax** | **bool** | Compounded rather than added. | [optional]
**notes** | **string** | How the rate was derived, for example from &#x60;section232Parameters&#x60;. | [optional]
**reliefs** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRelief[]**](TariffSearchPunitiveRelief.md) | Exemptions or overrides evaluated for this line. Present only when one was. | [optional]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

# # RestrictionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**destination_country** | **string** | ISO 3166-1 alpha-2. |
**country_of_origin** | **string** | ISO 3166-1 alpha-2. |
**ship_from** | **string** | ISO 3166-1 alpha-2. | [optional]
**hs_code** | **string** | A tariff code or any leading part of one, from a 2-digit chapter upwards. Accepted on restriction checks only.  Control lists are published at whatever level the control applies to — chapter &#x60;93&#x60; covers arms, heading &#x60;3604&#x60; covers fireworks — and matching runs against the full code and then each shorter prefix of it. So a chapter or a heading is a question worth asking here, not a truncated code.  &#x60;/calculations&#x60; does not accept these: pricing needs a code that resolves to a single tariff line, and the calculator rejects anything under 6 digits. | [optional]
**commodity** | [**\Avalara\SDK\Model\CrossBorder\V1\Commodity**](Commodity.md) | Required. &#x60;title&#x60; is mandatory; &#x60;description&#x60; is optional but strongly recommended, since several control lists are keyed on product characteristics (material, end use, technical thresholds) that an HS code alone does not express.  Always sent even when &#x60;hsCode&#x60; is present: an HS subheading can span both controlled and uncontrolled goods, so the text is what separates them. |

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

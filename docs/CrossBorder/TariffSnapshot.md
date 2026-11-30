# # TariffSnapshot

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ship_from** | **string** |  | [optional]
**destination_country** | **string** |  | [optional]
**country_of_origin** | **string** |  | [optional]
**hs_code** | **string** | The code the snapshot was computed for, with any separators removed. | [optional]
**title** | **string** |  | [optional]
**manufacturer_name** | **string** |  | [optional]
**shipment_type** | **string** |  | [optional]
**effective_date** | **\DateTime** | The effective date this snapshot describes. | [optional]
**effective_rate** | **string** | Total ad valorem duty as a decimal-fraction string (&#x60;\&quot;0.15\&quot;&#x60; is 15%): MFN, punitive and, where they apply, CVD/ADD. With &#x60;preferenceProgramApplicable&#x60;, it is only the selected FTA rate. With &#x60;postal&#x60;, it is only the punitive rates. Absent when a per-unit duty applies, since no single percentage then describes the duty. | [optional]
**effective_rate_formula** | **string** | How &#x60;effectiveRate&#x60; was assembled from the components below. | [optional]
**duty** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchDuty**](TariffSearchDuty.md) |  | [optional]
**has_restrictions** | **bool** |  | [optional]
**has_pga** | **bool** | Whether a partner government agency requirement applies at the destination. | [optional]
**restrictions** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchRestriction[]**](TariffSearchRestriction.md) |  | [optional]
**has_cvd** | **bool** |  | [optional]
**cvds** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchCvdAdd[]**](TariffSearchCvdAdd.md) | Countervailing duty orders that cover the product. | [optional]
**has_add** | **bool** |  | [optional]
**adds** | [**\Avalara\SDK\Model\CrossBorder\V1\TariffSearchCvdAdd[]**](TariffSearchCvdAdd.md) | Anti-dumping duty orders that cover the product. | [optional]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

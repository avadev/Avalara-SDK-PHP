# # ScreeningResult

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**decision** | [**\Avalara\SDK\Model\CrossBorder\V1\ScreeningDecision**](ScreeningDecision.md) |  |
**input_party** | [**\Avalara\SDK\Model\CrossBorder\V1\ScreeningParty**](ScreeningParty.md) | The submitted party, echoed. With multiple parties in one request this is what ties a result back to its input, and it is what a caller should retain as the record of what was screened. |
**matches** | [**\Avalara\SDK\Model\CrossBorder\V1\ScreeningMatch[]**](ScreeningMatch.md) | Matches for this party, ranked by &#x60;confidenceScore&#x60; descending. Empty when the decision is &#x60;clear&#x60;, including a &#x60;clear&#x60; a reviewer reached by overriding a &#x60;review&#x60; or &#x60;block&#x60;. The screening provider also scores weaker candidates for every party; on a &#x60;clear&#x60; they are not matches and are not returned. |

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

# # Restriction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | Direction of trade the control applies to: &#x60;import&#x60; for a control on goods entering the destination, &#x60;export&#x60; for one on goods leaving the origin. Omitted when the source does not say. Severity is not carried here — see &#x60;regulation&#x60;. | [optional]
**regulation** | **string** | How restrictive the control is; entries are ordered by it.  - &#x60;prohibited&#x60; — the goods cannot be imported on any terms; the shipment is   blocked. - &#x60;restricted&#x60; — the goods may be imported once a condition is met: a licence,   permit, certificate, documentation, labelling, a quota, or a PGA (Partner   Government Agency) requirement. &#x60;description&#x60; says which; &#x60;authority&#x60; names   the customs authority or agency that imposes it, and &#x60;reference&#x60; links to it. |
**description** | **string** |  |
**authority** | **string** | Issuing or enforcing authority. | [optional]
**reference** | **string** | Link to the authoritative source. | [optional]
**record_type** | **string** | The kind of record this entry is, which decides which of the detail fields below are filled — for example a PGA determination or a UFLPA (forced-labour) risk record. Not a closed list: new values may appear. An ordinary restriction is &#x60;RESTRICTION_RULE&#x60;, or has no &#x60;recordType&#x60;; treat both the same way. | [optional]
**pga_code** | **string** | The agency&#39;s own ACE flag code for this determination (for example &#x60;FD3&#x60;). | [optional]
**program_code2** | **string** | The agency&#39;s program code for this determination. | [optional]
**program_label1** | **string** | The agency&#39;s program name. | [optional]
**program_label2** | **string** | A secondary program name, when the agency has one. | [optional]
**pga_applicability** | **string** | Whether the agency requirement applies to this product. | [optional]
**why_selected** | **string** | Why this requirement was matched to the product. | [optional]
**what_could_change** | **string** | What could change whether the requirement applies. | [optional]
**when_apply** | **string** | When the requirement applies. | [optional]
**when_do_not_apply** | **string** | When the requirement does not apply. | [optional]
**questions_to_ask** | **string** | Questions to answer to confirm whether the requirement applies. | [optional]
**importer_action** | **string** | What the importer must do to meet the requirement. | [optional]
**pga_notes** | **string** | Additional notes on the requirement. | [optional]
**risk_level** | **string** | Risk level of the record, passed through as provided. Can appear on any &#x60;recordType&#x60;. | [optional]
**sector** | **string** | The industry sector the record applies to. | [optional]

[[Back to Model list]](../../../README.md#models) [[Back to API list]](../../../README.md#endpoints) [[Back to README]](../../../README.md)

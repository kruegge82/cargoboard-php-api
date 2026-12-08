# CostItemProduct

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**description** | **string** | Description for cost item. |
**type** | **string** | Cost item type. |
**subtype** | **string** | Detail of the cost item, or &#x60;null&#x60;. Examples: &#x60;PICKUP_ADVISE&#x60;, &#x60;TAIL_LIFT_DELIVERY&#x60;, &#x60;EXPRESS_12&#x60;, &#x60;FIX_10&#x60;, &#x60;TIME_SLOT_GROUPAGE_PARTNER&#x60;, &#x60;TIME_SLOT_CARGOBOARD_PREMIUM&#x60;, &#x60;TIME_SLOT_CUSTOMER&#x60;, &#x60;TIME_SLOT_CUSTOMER_PREMIUM&#x60;. New values can be added; don&#39;t fail on unknown ones. |
**price** | [**\kruegge82\cargoboard\Model\Price**](Price.md) |  |
**price_part_vat** | [**\kruegge82\cargoboard\Model\CostItemProductPricePartVat**](CostItemProductPricePartVat.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

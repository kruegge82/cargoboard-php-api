# OrderProduct

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The id of product. |
**product** | **string** | The product. |
**truck_type** | **string** | Vehicle used for direct loads, e.g. &#x60;DIRECT_BUS&#x60; or &#x60;DIRECT_TRUCK_40&#x60;. | [optional]
**price** | [**\kruegge82\cargoboard\Model\Price**](Price.md) |  |
**price_standard** | [**\kruegge82\cargoboard\Model\Price**](Price.md) |  | [optional]
**pickup_on** | **\DateTime** |  |
**pickup_at_from** | **\DateTime** |  |
**pickup_at_until** | **\DateTime** |  |
**runtime** | [**\kruegge82\cargoboard\Model\Runtime**](Runtime.md) |  |
**delivery** | [**\kruegge82\cargoboard\Model\Delivery**](Delivery.md) |  |
**cost_items** | [**\kruegge82\cargoboard\Model\CostItemProduct[]**](CostItemProduct.md) |  |
**co2_emission** | [**\kruegge82\cargoboard\Model\CO2Emission**](CO2Emission.md) | CO2Emission details. |
**reference** | **string** | Cargoboard shipment reference — used in all communication about the shipment. |
**transport_type** | **string** | &#x60;GROUPAGE&#x60;, &#x60;PART_LOAD&#x60; or &#x60;DIRECT&#x60;. | [optional]
**estimated_time_window** | [**\kruegge82\cargoboard\Model\QuotationProductEstimatedTimeWindow**](QuotationProductEstimatedTimeWindow.md) |  | [optional]
**platform_tracking_url** | **string** | Ready-to-use tracking page for your customers — see [Share a tracking link](https://docs.cargoboard.com/reference/share-a-tracking-link-with-your-customers). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

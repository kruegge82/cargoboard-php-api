# Quotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**product** | **string** | Shipment product. |
**transport_type** | **string** | &#x60;GROUPAGE&#x60;, &#x60;PART_LOAD&#x60; or &#x60;DIRECT&#x60;. | [optional]
**customer_order_code** | **string** | Your own reference, e.g. a delivery note number. Appears on documents as customer order number. | [optional]
**coupon_code** | **string** | A code applied by customer that will allow for special actions like discount etc. | [optional]
**wants_export_declaration** | **bool** | Cargoboard handles the export declaration. Only for shipments to or from non-EU countries (e.g. &#x60;CH&#x60;, &#x60;GB&#x60;, &#x60;NO&#x60;). | [optional] [default to false]
**wants_climate_contribution** | **bool** | Climate contribution to reduce the negative environmental impact of this shipment. | [optional] [default to true]
**wants_insurance** | **bool** | Cargoboard arranges transport insurance for this shipment. Requires &#x60;valueOfGoodsAmount&#x60;. | [optional] [default to false]
**incoterm** | **string** | Use &#x60;STANDARD&#x60;. For shipments to Switzerland or the UK use &#x60;DAP_CLEARED&#x60; or &#x60;DAP_UNCLEARED&#x60;. | [optional]
**shipper** | [**\kruegge82\cargoboard\Model\ShipperQuotation**](ShipperQuotation.md) |  |
**consignee** | [**\kruegge82\cargoboard\Model\ConsigneeQuotation**](ConsigneeQuotation.md) |  |
**value_of_goods_amount** | **float** | Declared value for insurance and customs, net: the total price your customer pays, including transport and other costs. Required with &#x60;wantsInsurance&#x60;. | [optional]
**value_of_goods_currency** | **string** | Currency of &#x60;valueOfGoodsAmount&#x60;. Only &#x60;EUR&#x60;. | [optional]
**lines** | [**\kruegge82\cargoboard\Model\LineQuotation[]**](LineQuotation.md) | Line for a product. |
**id** | **string** |  | [optional]
**status** | **string** | Status of order. Possible values INITIALIZED, CREATED, CANCELLED | [optional]
**customer_id** | **string** | Id of customer. | [optional]
**sequence** | **float** | Sequence of quotation. | [optional]
**runtime_days_min** | **float** | Runtime days minimum. | [optional]
**runtime_days_max** | **float** | Runtime days maximum. | [optional]
**price_amount** | **float** | Price amount. | [optional]
**price_currency** | **string** | Price currency. Possible values: EUR. | [optional]
**price_amount_standard** | **float** | Price amount standard. | [optional]
**price_currency_standard** | **string** | Price currency standard. Possible values EUR | [optional]
**placed_at** | **\DateTime** | Date of order placement | [optional]
**created_at** | **\DateTime** | Date of creation of order | [optional]
**updated_at** | **\DateTime** | Date of update of order | [optional]
**truck_type** | **string** | Vehicle used for direct loads, e.g. &#x60;DIRECT_BUS&#x60; or &#x60;DIRECT_TRUCK_40&#x60;. | [optional]
**lines_weight** | **float** | Lines weight of quotation. | [optional]
**lines_volume** | **float** | Lines volume of quotation. | [optional]
**lines_pallet_bays** | **float** | Lines pallet bays of quotation. | [optional]
**lines_loading_meter** | **float** | Lines loading meter of quotation. | [optional]
**co2_emission_amount** | **float** | CO2 Emission amount of quotation. | [optional]
**co2_emission_value** | **float** | CO2 Emission value of quotation. | [optional]
**co2_emission_unit** | **string** | CO2 Emission unit of quotation. | [optional]
**actual_price** | **float** | Actual price of quotation. | [optional]
**actual_price_standard** | **float** | Actual standard price of quotation. | [optional]
**cost_items** | [**\kruegge82\cargoboard\Model\CostItemQuotation[]**](CostItemQuotation.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

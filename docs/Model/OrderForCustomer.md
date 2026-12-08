# OrderForCustomer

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
**is_supplying_company_or_receiving_customer** | **bool** | Required for shipments to or from non-EU countries such as Switzerland (VAT). &#x60;true&#x60; if you are the supplying company or the receiving customer. | [optional]
**shipper** | [**\kruegge82\cargoboard\Model\ShipperOrder**](ShipperOrder.md) |  |
**consignee** | [**\kruegge82\cargoboard\Model\ConsigneeOrder**](ConsigneeOrder.md) |  |
**value_of_goods_amount** | **float** | Declared value for insurance and customs, net: the total price your customer pays, including transport and other costs. Required with &#x60;wantsInsurance&#x60;. | [optional]
**value_of_goods_currency** | **string** | Currency of &#x60;valueOfGoodsAmount&#x60;. Only &#x60;EUR&#x60;. | [optional]
**lines** | [**\kruegge82\cargoboard\Model\LineOrder[]**](LineOrder.md) | Line for a product. |
**id** | **string** | Id of order. | [optional]
**sequence** | **float** | Sequence of order. | [optional]
**status** | **string** | Status of order. Possible values INITIALIZED, CREATED, WAITING_FOR_PAYMENT, CANCELLED | [optional]
**customer_id** | **string** | Id of customer. | [optional]
**quotation_id** | **string** | Id of quotation. | [optional]
**reference** | **string** | Reference of order. | [optional]
**payment_method** | **string** | Payment methods of order. Possible values INVOICE, SEPA, PAY_PAL, GIROPAY, CREDIT_CARD, DIRECT_DEBIT, PREPAYMENT, NO_PAYMENT | [optional]
**refund_type** | **string** | RefundType of order. Possible values FULL, PARTIAL, NO | [optional]
**easybill_invoices** | [**\kruegge82\cargoboard\Model\Invoice[]**](Invoice.md) |  | [optional]
**runtime_days_min** | **float** | Runtime days minimum. | [optional]
**runtime_days_max** | **float** | Runtime days maximum. | [optional]
**price_amount** | **float** | Price amount. | [optional]
**price_currency** | **string** | Price currency. Possible values EUR | [optional]
**price_amount_standard** | **float** | Price amount standard. | [optional]
**price_currency_standard** | **string** | Price currency standard. Possible values EUR | [optional]
**placed_at** | **\DateTime** | Date of order placement | [optional]
**created_at** | **\DateTime** | Date of creation of order | [optional]
**updated_at** | **\DateTime** | Date of update of order | [optional]
**truck_type** | **string** | Vehicle used for direct loads, e.g. &#x60;DIRECT_BUS&#x60; or &#x60;DIRECT_TRUCK_40&#x60;. | [optional]
**shipment_status** | **string** | Shipment status of order. Possible values CREATED, IN_DISPOSITION, COLLECTED, TRANSIT, DELIVERED, ACTION_REQUIRED, CANCELLED, IN_DELIVERY, SCHEDULED, WAITING_FOR_CUSTOMER, CUSTOMS_CLEARANCE, MISSING_INFORMATION, ALL_DOCUMENTS_PRESENT | [optional]
**lines_weight** | **float** | Lines weight of quotation. | [optional]
**lines_volume** | **float** | Lines volume of quotation. | [optional]
**lines_pallet_bays** | **float** | Lines pallet bays of quotation. | [optional]
**lines_loading_meter** | **float** | Lines loading meter of quotation. | [optional]
**co2_emission_amount** | **float** | CO2 Emission amount of quotation. | [optional]
**co2_emission_value** | **float** | CO2 Emission value of quotation. | [optional]
**co2_emission_unit** | **string** | CO2 Emission unit of quotation. | [optional]
**actual_price** | **float** | Actual price of order. | [optional]
**actual_price_standard** | **float** | Actual standard price of order. | [optional]
**gross_actual_price** | **float** | Gross actual price of order. | [optional]
**cost_items** | [**\kruegge82\cargoboard\Model\CostItemOrderForCustomer[]**](CostItemOrderForCustomer.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

# CreateQuotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**product** | **string** | Shipment product — see [Shipment Products](https://docs.cargoboard.com/reference/choose-transport-type). &#x60;FIX&#x60; products require &#x60;consignee.deliveryOn&#x60;. |
**shipper** | [**\kruegge82\cargoboard\Model\ShipperQuotation**](ShipperQuotation.md) |  |
**consignee** | [**\kruegge82\cargoboard\Model\ConsigneeQuotation**](ConsigneeQuotation.md) |  |
**lines** | [**\kruegge82\cargoboard\Model\LineQuotation[]**](LineQuotation.md) | Goods to ship — one entry per group of identical handling units. See [Package types](https://docs.cargoboard.com/reference/lines-packagetypes-and-content). |
**customer_order_code** | **string** | Your own reference, e.g. a delivery note number. Appears on documents as customer order number. | [optional]
**coupon_code** | **string** | A code applied by customer that will allow for special actions like discount etc. | [optional]
**wants_export_declaration** | **bool** | Cargoboard handles the export declaration. Only for shipments to or from non-EU countries (e.g. &#x60;CH&#x60;, &#x60;GB&#x60;, &#x60;NO&#x60;). | [optional] [default to false]
**wants_climate_contribution** | **bool** | Climate contribution to reduce the negative environmental impact of this shipment. | [optional] [default to true]
**wants_insurance** | **bool** | Cargoboard arranges transport insurance for this shipment. Requires &#x60;valueOfGoodsAmount&#x60;. | [optional] [default to false]
**wants_signature_required_parcel** | **bool** | Parcel service: signature required upon delivery. | [optional] [default to false]
**wants_direct_delivery_parcel** | **bool** | Parcel service: direct delivery without hub sorting. | [optional] [default to false]
**customs_tariff_quantity** | **float** | Customs tariff quantity. | [optional]
**wants_non_transshipment** | **bool** | Shipment must not be transshipped en route. | [optional] [default to false]
**value_of_goods_amount_eur** | **float** | Value of goods converted to EUR. | [optional]
**value_of_goods_amount** | **float** | Declared value for insurance and customs, net: the total price your customer pays, including transport and other costs. Required with &#x60;wantsInsurance&#x60;. | [optional]
**value_of_goods_currency** | **string** | Currency of &#x60;valueOfGoodsAmount&#x60;. Only &#x60;EUR&#x60;. | [optional]
**incoterm** | **string** | Use &#x60;STANDARD&#x60;. For shipments to Switzerland or the UK use &#x60;DAP_CLEARED&#x60; or &#x60;DAP_UNCLEARED&#x60;. | [optional]
**is_supplying_company_or_receiving_customer** | **bool** | Required for shipments to or from non-EU countries such as Switzerland (VAT). &#x60;true&#x60; if you are the supplying company or the receiving customer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

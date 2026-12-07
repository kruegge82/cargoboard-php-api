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
**wants_export_declaration** | **bool** | A service where shipment will be declared for customs. Some customers do this by themselves and others book this option. This service should be only possible if shipment goes to, or comes from a country outside of the EU, like Great Britain, Norway, Switzerland. | [optional] [default to false]
**wants_climate_contribution** | **bool** | Climate contribution to reduce the negative environmental impact of this shipment. | [optional] [default to true]
**wants_insurance** | **bool** | Cargoboard arranges transport insurance for this shipment. Requires &#x60;valueOfGoodsAmount&#x60;. | [optional] [default to false]
**wants_signature_required_parcel** | **bool** | Parcel service: signature required upon delivery. | [optional] [default to false]
**wants_direct_delivery_parcel** | **bool** | Parcel service: direct delivery without hub sorting. | [optional] [default to false]
**customs_tariff_quantity** | **float** | Customs tariff quantity. | [optional]
**wants_non_transshipment** | **bool** | Shipment must not be transshipped en route. | [optional] [default to false]
**value_of_goods_amount_eur** | **float** | Value of goods converted to EUR. | [optional]
**value_of_goods_amount** | **float** | Amount of money - value of goods for insurance or customs | [optional]
**value_of_goods_currency** | **string** | Currency of value of goods. Possible values EUR | [optional]
**incoterm** | **string** | Incoterm. Use &#x60;STANDARD&#x60; in general. For shipments to Switzerland or the UK use &#x60;DAP_CLEARED&#x60; or &#x60;DAP_UNCLEARED&#x60;. | [optional]
**is_supplying_company_or_receiving_customer** | **bool** | Has to be set if shipment is going to Switzerland or other non-EU countries for tax reasons. If true customer is supplying company or receiving customer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

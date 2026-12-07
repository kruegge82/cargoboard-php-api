# ConsigneeOrder

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Company or person name of the consignee. |
**contact_person** | [**\kruegge82\cargoboard\Model\ContactPerson**](ContactPerson.md) |  | [optional]
**address** | [**\kruegge82\cargoboard\Model\AddressOrder**](AddressOrder.md) |  |
**neutral_data** | [**\kruegge82\cargoboard\Model\NeutralData**](NeutralData.md) | Neutral address shown to the shipper instead of the real delivery address. The truck never goes to this address. Not available for parcel shipments. | [optional]
**is_private_customer** | **bool** | Set to &#x60;true&#x60; if the consignee is a private person (B2C); a surcharge applies. Also book a delivery option: &#x60;wantsContactBeforeDelivery&#x60; (delivery notification) or &#x60;wantsDeliveryWithoutConsigneePresence&#x60; (release to deposit) — see [Private consignees](https://docs.cargoboard.com/reference/address-fields#private-consignees-b2c). | [optional] [default to false]
**wants_contact_before_delivery** | **bool** | A service where a Logistic Company contacts the customer by phone days/hours before the delivery and arranges an appointment for the delivery. This is often booked when a customer is not on site every time and needs an exact time. | [optional] [default to false]
**wants_phone_call_from_driver_before_delivery** | **bool** | A service where a Logistic Company contacts the customer by phone about 30 - 60 minutes before arriving at the customer location to deliver the shipment. | [optional] [default to false]
**wants_delivery_without_consignee_presence** | **bool** | A service where delivery will not require consignee presence. | [optional] [default to false]
**wants_tail_lift_truck** | **bool** | Additional service: truck with tail lift for delivery. Automatically sets &#x60;unloadingType&#x60; to &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; if no unloading type is given. | [optional]
**delivery_on** | **\DateTime** | Fixed delivery day (&#x60;YYYY-MM-DD&#x60;, Monday to Friday). Required for &#x60;FIX&#x60; products and not allowed for other products. | [optional]
**delivery_time_slot** | [**\kruegge82\cargoboard\Model\DeliveryTimeSlot**](DeliveryTimeSlot.md) | Booked delivery time slot details. | [optional]
**unloading_type** | **string** | How the vehicle is unloaded. &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; automatically books a tail lift truck. &#x60;MANUAL_BY_HAND&#x60; is only possible with vans (&#x60;DIRECT_BUS&#x60;, &#x60;DIRECT_BUS_PLANE&#x60;, &#x60;DIRECT_BUS_PLANE_XXL&#x60;) — see [Van/Truck Product](https://docs.cargoboard.com/reference/vantruck-product#loading-and-unloading-type). | [optional]
**free_text_for_delivery** | **string** | Notes for the delivery, e.g. opening hours or break times. | [optional]
**reference** | **string** | Reference the driver uses when notifying the consignee. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

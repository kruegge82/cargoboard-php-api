# ShipperQuotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Company or person name of the shipper. Required for orders. | [optional]
**contact_person** | [**\kruegge82\cargoboard\Model\ContactPerson**](ContactPerson.md) |  | [optional]
**address** | [**\kruegge82\cargoboard\Model\AddressQuotation**](AddressQuotation.md) |  |
**neutral_data** | [**\kruegge82\cargoboard\Model\NeutralData**](NeutralData.md) | Neutral address shown to the consignee instead of the real pickup address. The truck never goes to this address. Not available for parcel shipments. | [optional]
**pickup_at_from** | **\DateTime** | Date with time of start of pickup for the product. Allowed days are days from Monday till Friday. Either pickupOn or pickupAtFrom and pickupAtUntil is enough to be set. If value of pickupOn and pickupAtFrom and pickupAtUntil is set, date part (a day) must be the same. | [optional]
**pickup_at_until** | **\DateTime** | Date with time of end of pickup for the product. Allowed days are days from Monday till Friday. Either pickupOn or pickupAtFrom and pickupAtUntil is enough to be set. If value of pickupOn and pickupAtFrom and pickupAtUntil is set, date part (a day) must be the same. | [optional]
**pickup_on** | **\DateTime** | Date without time of pickup for the product. Allowed days are days from Monday till Friday. Either pickupOn or pickupAtFrom and pickupAtUntil is enough to be set. If value of pickupOn and pickupAtFrom and pickupAtUntil is set, date part (a day) must be the same. | [optional]
**wants_contact_before_pickup** | **bool** | A service where a Logistic Company contacts the customer by phone days/hours before the pickup and arranges an appointment for the pickup. This is often booked when a customer is not on site every time and needs an exact time. | [optional]
**wants_tail_lift_truck** | **bool** | Additional service: truck with tail lift for pickup. Automatically sets &#x60;loadingType&#x60; to &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; if no loading type is given. | [optional]
**loading_type** | **string** | How the vehicle is loaded. &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; automatically books a tail lift truck. &#x60;MANUAL_BY_HAND&#x60; is only possible with vans (&#x60;DIRECT_BUS&#x60;, &#x60;DIRECT_BUS_PLANE&#x60;, &#x60;DIRECT_BUS_PLANE_XXL&#x60;) — see [Van/Truck Product](https://docs.cargoboard.com/reference/vantruck-product#loading-and-unloading-type). | [optional]
**free_text_for_pickup** | **string** | Notes for the pickup, e.g. opening hours or break times. | [optional]
**reference** | **string** | Reference the driver uses when notifying the shipper. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

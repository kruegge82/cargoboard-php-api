# ShipperQuotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Company or person name of the shipper. Required for orders. | [optional]
**contact_person** | [**\kruegge82\cargoboard\Model\ContactPerson**](ContactPerson.md) |  | [optional]
**address** | [**\kruegge82\cargoboard\Model\AddressQuotation**](AddressQuotation.md) |  |
**neutral_data** | [**\kruegge82\cargoboard\Model\NeutralData**](NeutralData.md) | Neutral address shown to the consignee instead of the real pickup address. The truck never goes to this address. Not available for parcel shipments. | [optional]
**pickup_at_from** | **\DateTime** | Start of the pickup window (ISO 8601), Monday to Friday. Send with &#x60;pickupAtUntil&#x60;; both on the same day. | [optional]
**pickup_at_until** | **\DateTime** | End of the pickup window (ISO 8601). Send with &#x60;pickupAtFrom&#x60;; both on the same day. | [optional]
**pickup_on** | **\DateTime** | Pickup day (&#x60;YYYY-MM-DD&#x60;), Monday to Friday. Alternatively send a pickup window with &#x60;pickupAtFrom&#x60; and &#x60;pickupAtUntil&#x60; on the same day. | [optional]
**wants_contact_before_pickup** | **bool** | Additional service: the pickup is agreed with the shipper by phone in advance (pickup notification). | [optional]
**wants_tail_lift_truck** | **bool** | Additional service: truck with tail lift for pickup. Automatically sets &#x60;loadingType&#x60; to &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; if no loading type is given. | [optional]
**loading_type** | **string** | How the vehicle is loaded. &#x60;LIFTING_PLATFORM_OR_TAIL_LIFT_TRUCK&#x60; automatically books a tail lift truck. &#x60;MANUAL_BY_HAND&#x60; is only possible with vans (&#x60;DIRECT_BUS&#x60;, &#x60;DIRECT_BUS_PLANE&#x60;, &#x60;DIRECT_BUS_PLANE_XXL&#x60;) — see [Van/Truck Product](https://docs.cargoboard.com/reference/vantruck-product#loading-and-unloading-type). | [optional]
**free_text_for_pickup** | **string** | Notes for the pickup, e.g. opening hours or break times. | [optional]
**reference** | **string** | Reference the driver uses when notifying the shipper. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

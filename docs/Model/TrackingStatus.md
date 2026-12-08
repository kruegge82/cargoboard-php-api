# TrackingStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**originated_at** | **\DateTime** | Date and time when status event happened. |
**code** | **string** | Cargoboard status code, e.g. &#x60;50&#x60; &#x3D; delivered. New codes can be added; don&#39;t fail on unknown ones. See [Tracking](https://docs.cargoboard.com/reference/track-trace-shipment-status). |
**message** | **string** | Message for the event. | [optional]
**waiting_minutes** | **float** | Waiting time in minutes. | [optional]
**emitted_by** | **string** | Id of executive partner | [optional]
**name_of_signer** | **string** | Name of signer. | [optional]
**vehicle_latitude** | **float** | Latitude of coordinates. | [optional]
**vehicle_longitude** | **float** | Longitude of coordinates. | [optional]
**stops_until_collection** | **float** | Stops until collection. | [optional]
**stops_until_delivery** | **float** | Stops until delivery. | [optional]
**created_at** | **\DateTime** | Date and time when the tracking event was created in the system (may differ from originatedAt). | [optional]
**estimated_pickup_at_from** | **\DateTime** | Estimated start of pickup window. | [optional]
**estimated_pickup_at_until** | **\DateTime** | Estimated end of pickup window. | [optional]
**estimated_delivery_at_from** | **\DateTime** | Estimated start of delivery window. | [optional]
**estimated_delivery_at_until** | **\DateTime** | Estimated end of delivery window. | [optional]
**location** | [**\kruegge82\cargoboard\Model\TrackingLocation**](TrackingLocation.md) | Location associated with this tracking event. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

# DeliveryTimeSlot

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**performed_by** | **string** | Who books the slot. &#x60;CARGOBOARD&#x60;: we book it in the portal after your order. &#x60;CUSTOMER&#x60;: you have already booked it; then send &#x60;deliveryFrom&#x60; and &#x60;deliveryUntil&#x60;. Groupage shipments only allow &#x60;CARGOBOARD&#x60;. |
**delivery_target** | **string** | Portal or site where the slot is booked. &#x60;MARKETS_DIY_STORES&#x60; covers supermarkets and DIY stores. Use &#x60;ANOTHER&#x60; for any other portal and name it in &#x60;deliveryTargetAnother&#x60;. |
**delivery_target_another** | **string** | Name of the booking portal. Required if &#x60;deliveryTarget&#x60; is &#x60;ANOTHER&#x60;, not allowed otherwise. | [optional]
**reference** | **string** | What the site needs to identify the delivery. Amazon: PO and FBA/ASN number. Transporeon: order number. Cargoclix: name and city of the receiving site, plus its reference. Otherwise: the delivery reference of the site. | [optional]
**deeplink_url** | **string** | Optional link to the booking in the portal. | [optional]
**delivery_from** | **\DateTime** | Start of the booked slot (UTC). Required if &#x60;performedBy&#x60; is &#x60;CUSTOMER&#x60;; leave it out if &#x60;CARGOBOARD&#x60; books. &#x60;deliveryFrom&#x60; and &#x60;deliveryUntil&#x60; must lie between 06:00 and 16:00 UTC. | [optional]
**delivery_until** | **\DateTime** | End of the booked slot (UTC). Send together with &#x60;deliveryFrom&#x60;; must be after it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

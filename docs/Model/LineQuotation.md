# LineQuotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**content** | **string** | Description of the goods. |
**unit_quantity** | **int** | Number of identical units in this line. |
**unit_package_type** | **string** | Package type of one unit. Common values: &#x60;EP&#x60; one-way pallet, &#x60;FP&#x60; euro pallet, &#x60;GP&#x60; euro box pallet (Gitterbox), &#x60;KI&#x60; wooden crate, &#x60;KT&#x60; carton (also used for parcel shipments), &#x60;PA&#x60; package, &#x60;CC&#x60; collico, &#x60;PARTIE&#x60; part load by loading meter. &#x60;DIRECT_*&#x60; values book a complete vehicle (e.g. &#x60;DIRECT_BUS&#x60; &#x3D; Sprinter) and require the product &#x60;DIRECT&#x60; (&#x60;DIRECT_TRUCK_40&#x60; also works with &#x60;EXPRESS&#x60;) — see [Van/Truck Product](https://docs.cargoboard.com/reference/vantruck-product). |
**unit_length** | **int** | Length of one unit in centimeters. |
**unit_width** | **int** | Width of one unit in centimeters. |
**unit_height** | **int** | Height of one unit in centimeters. |
**unit_weight** | **float** | Weight of one unit in kilograms. |
**is_stackable** | **bool** | Set to &#x60;true&#x60; if the units can be stacked. | [optional] [default to false]
**wants_pallet_exchange** | **bool** | Set to &#x60;true&#x60; if you want a pallet exchange. Only for &#x60;FP&#x60;, &#x60;GP&#x60;, &#x60;PARTIE&#x60; and &#x60;DIRECT_*&#x60;. | [optional] [default to false]
**additional_euro_pallets** | **float** | Additional euro Pallets for the line (e.g. as top or side protection). | [optional]
**combined_nomenclature_code** | **string** | Combined Nomenclature (customs tariff) code for the line&#39;s content. | [optional]
**additional_gitter_boxes** | **float** | Additional wire mesh boxes (Gitterboxen), e.g. as top or side protection. Only with &#x60;GP&#x60;. | [optional]
**dangerous_goods** | [**\kruegge82\cargoboard\Model\DangerousGoodQuotation[]**](DangerousGoodQuotation.md) | Dangerous goods (ADR) contained in this line — see [Dangerous Goods](https://docs.cargoboard.com/reference/dangerous-goods). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

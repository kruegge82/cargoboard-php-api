# LineOrder

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**content** | **string** | Description of the goods. |
**unit_quantity** | **int** | Number of identical units in this line. |
**unit_package_type** | **string** | Package type of one unit. |
**unit_length** | **int** | Length of one unit in centimeters. |
**unit_width** | **int** | Width of one unit in centimeters. |
**unit_height** | **int** | Height of one unit in centimeters. |
**unit_weight** | **float** | Weight of one unit in kilograms. |
**is_stackable** | **bool** | The units can be stacked. | [optional] [default to false]
**wants_pallet_exchange** | **bool** | Pallet exchange requested. | [optional] [default to false]
**volume** | **float** | Volume for the line. | [optional]
**pallet_bays** | **float** | Pallet bays for the line. | [optional]
**loading_meter** | **float** | Loading meter for the line. | [optional]
**additional_euro_pallets** | **float** | Additional euro Pallets for the line (e.g. as top or side protection). | [optional]
**combined_nomenclature_code** | **string** | Combined Nomenclature (customs tariff) code for the line&#39;s content. | [optional]
**additional_gitter_boxes** | **float** | Additional wire mesh boxes (Gitterboxen) for the line (e.g. as top or side protection). | [optional]
**dangerous_goods** | [**\kruegge82\cargoboard\Model\DangerousGoodOrder[]**](DangerousGoodOrder.md) | Dangerous Goods for an order line. | [optional]
**barcodes** | [**\kruegge82\cargoboard\Model\Barcode[]**](Barcode.md) | Barcodes - one per every unit in line. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

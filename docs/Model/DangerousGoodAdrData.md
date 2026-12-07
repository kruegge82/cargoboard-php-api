# DangerousGoodAdrData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**packing_group** | **string** | ADR packing group this entry applies to (&#x60;I&#x60;, &#x60;II&#x60; or &#x60;III&#x60;), or &#x60;null&#x60; if the UN number has no packing group. |
**proper_shipping_name** | **string** | Proper shipping name according to ADR. |
**adr_class** | **string** | ADR class. |
**classification_code** | **string** | ADR classification code. | [optional]
**adr_release** | **string** | ADR release / version code. | [optional]
**labels** | [**\kruegge82\cargoboard\Model\DangerousGoodAdrLabels**](DangerousGoodAdrLabels.md) |  |
**tunnel_restriction** | **string** | Tunnel restriction code. | [optional]
**limited_quantity_code** | **string** | Limited Quantity code. | [optional]
**limited_quantity_quantity_text** | **string** | Maximum quantity per inner packaging for Limited Quantity. | [optional]
**exempted_quantity_type** | **string** | Excepted Quantity code. | [optional]
**packaging_instructions** | **string** | ADR packing instructions. | [optional]
**general_special_regulations** | **string** | ADR special provisions. | [optional]
**flags** | [**\kruegge82\cargoboard\Model\DangerousGoodAdrFlags**](DangerousGoodAdrFlags.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

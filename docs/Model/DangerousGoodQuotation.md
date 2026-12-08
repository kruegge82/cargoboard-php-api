# DangerousGoodQuotation

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**un_no** | **string** | UN number, e.g. &#x60;3480&#x60;. | [optional]
**substance_name** | **string** | Proper shipping name according to ADR. | [optional]
**package_quantity** | **int** | Optional. Leave it empty, or send the same value as &#x60;quantity&#x60;. | [optional]
**package_type** | **string** | Descriptive packaging name in the national language, singular, without abbreviations or ADR codes — e.g. &#x60;FASS&#x60;, &#x60;KISTE&#x60;, &#x60;KANISTER aus Aluminium&#x60;. |
**quantity** | **int** | Number of dangerous goods packages of this type. This is the authoritative value — always fill it. | [optional]
**weight_gross** | **int** | Gross weight in kilograms. Must not exceed the line weight (&#x60;unitWeight&#x60; × &#x60;unitQuantity&#x60;). | [optional]
**weight_net_or_volume** | **int** | Net weight (kg) or volume (l), depending on &#x60;weightNetOrVolumeUnit&#x60;. | [optional]
**weight_net_or_volume_unit** | **string** | &#x60;NGW&#x60; &#x3D; net weight in kilograms, &#x60;LIT&#x60; &#x3D; volume in litres. Other values are not supported. | [optional]
**risk_additional1** | **string** | Additional (subsidiary) hazard label. | [optional]
**risk_additional2** | **string** | Additional (subsidiary) hazard label. | [optional]
**risk_additional3** | **string** | Additional (subsidiary) hazard label. | [optional]
**is_special_provision188** | **bool** | Special provision 188 applies (small lithium cell/battery exemption). | [optional]
**risk_main** | **string** | Primary hazard label, e.g. &#x60;9A&#x60;. Main and additional labels must be different. | [optional]
**points_total** | **int** | Total ADR points. | [optional]
**points_multiplier** | **int** | ADR multiplier used to calculate the points. | [optional]
**adr_version** | **string** | ADR version. Currently only &#x60;ADR2025&#x60; is supported. | [optional]
**classification_code** | **string** | ADR classification code, e.g. &#x60;M4&#x60;. | [optional]
**packaging_group** | **string** | ADR packing group (&#x60;I&#x60;, &#x60;II&#x60;, &#x60;III&#x60;), or &#x60;null&#x60; if none applies. | [optional]
**is_exempted_quantity** | **bool** | Transported as Excepted Quantity (EQ). | [optional]
**is_limited_quantity** | **bool** | Transported as Limited Quantity (LQ). | [optional]
**is_high_consequences_dangerous_good** | **bool** | High consequence dangerous goods. | [optional]
**technical_name_for_not_otherwise_specified_substances** | **string** | Technical name for N.O.S. entries. | [optional]
**net_explosive_mass** | **int** | Net explosive mass in kilograms (class 1). | [optional]
**transport_category** | **string** | ADR transport category. | [optional]
**tunnel_restriction** | **string** | ADR tunnel restriction code, e.g. &#x60;(E)&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

# kruegge82\cargoboard\QuotationsApi

Request binding prices for shipments and book them.

All URIs are relative to https://api-sandbox.cargoboard.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bookAnOrderBasedOnAQuotation()**](QuotationsApi.md#bookAnOrderBasedOnAQuotation) | **POST** /v1/quotations/{id}/book | Book an Order Based on a Quotation |
| [**getAQuotation()**](QuotationsApi.md#getAQuotation) | **GET** /v1/quotations/{id} | Get a Quotation |
| [**getQuotations()**](QuotationsApi.md#getQuotations) | **GET** /v1/quotations | List quotations |
| [**placeAQuotation()**](QuotationsApi.md#placeAQuotation) | **POST** /v1/quotations | Place a Quotation |


## `bookAnOrderBasedOnAQuotation()`

```php
bookAnOrderBasedOnAQuotation($id, $create_order, $x_transport_type_parcel_is_active): \kruegge82\cargoboard\Model\ResponseCreateOrder
```

Book an Order Based on a Quotation

Books a transport order based on an existing quotation. Send the complete order in the request body — the same body as for [Place an Order](https://docs.cargoboard.com/reference/place-an-order); the price is calculated from this body.  **Production:** every order is executed and billed — test in the [sandbox](https://docs.cargoboard.com/reference/test-and-production-system) first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\QuotationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Quotation ID (`data.id` from Place a Quotation).
$create_order = new \kruegge82\cargoboard\Model\CreateOrder(); // \kruegge82\cargoboard\Model\CreateOrder
$x_transport_type_parcel_is_active = true; // string | Set to `true` (or `1` / `yes`) to book a parcel shipment instead of freight. See [Parcel Shipments](https://docs.cargoboard.com/reference/book-parcel-shipments).

try {
    $result = $apiInstance->bookAnOrderBasedOnAQuotation($id, $create_order, $x_transport_type_parcel_is_active);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling QuotationsApi->bookAnOrderBasedOnAQuotation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Quotation ID (&#x60;data.id&#x60; from Place a Quotation). | |
| **create_order** | [**\kruegge82\cargoboard\Model\CreateOrder**](../Model/CreateOrder.md)|  | |
| **x_transport_type_parcel_is_active** | **string**| Set to &#x60;true&#x60; (or &#x60;1&#x60; / &#x60;yes&#x60;) to book a parcel shipment instead of freight. See [Parcel Shipments](https://docs.cargoboard.com/reference/book-parcel-shipments). | [optional] |

### Return type

[**\kruegge82\cargoboard\Model\ResponseCreateOrder**](../Model/ResponseCreateOrder.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAQuotation()`

```php
getAQuotation($id): \kruegge82\cargoboard\Model\ResponseGetQuotation
```

Get a Quotation

Returns a single quotation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\QuotationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Quotation ID (`data.id` from Place a Quotation).

try {
    $result = $apiInstance->getAQuotation($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling QuotationsApi->getAQuotation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Quotation ID (&#x60;data.id&#x60; from Place a Quotation). | |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetQuotation**](../Model/ResponseGetQuotation.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getQuotations()`

```php
getQuotations($take, $cursor, $order_by, $filter, $filter_operator, $total): \kruegge82\cargoboard\Model\ResponseGetQuotations
```

List quotations

Returns your quotations as a paginated list. Supports paging, sorting and filtering. The `links` array contains `next` / `previous` page links — see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\QuotationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$take = 56; // int | Number of results per page (max. 50). Always set this parameter.
$cursor = 3.4; // float | Cursor for the next page — take the value from the previous response.
$order_by = array('order_by_example'); // string[] | Sort order: `sequence` (ascending, default) or `-sequence` (descending). Other values return `422`.
$filter = array('filter_example'); // string[] | Filter expression `<field><operator><value>`, e.g. `product=STANDARD` or `createdAt>=2026-01-01`. Operators: `=`, `!=`, `<`, `<=`, `>`, `>=`, `~` (contains). Use `|` for OR on one field, e.g. `status=INITIALIZED|CREATED`. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching). Allowed fields: see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching#filterable-fields).
$filter_operator = 'AND'; // string | How multiple filters are combined: `AND` (default) or `OR`.
$total = false; // bool | Set to `true` to include the total number of results.

try {
    $result = $apiInstance->getQuotations($take, $cursor, $order_by, $filter, $filter_operator, $total);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling QuotationsApi->getQuotations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **take** | **int**| Number of results per page (max. 50). Always set this parameter. | [optional] |
| **cursor** | **float**| Cursor for the next page — take the value from the previous response. | [optional] |
| **order_by** | [**string[]**](../Model/string.md)| Sort order: &#x60;sequence&#x60; (ascending, default) or &#x60;-sequence&#x60; (descending). Other values return &#x60;422&#x60;. | [optional] |
| **filter** | [**string[]**](../Model/string.md)| Filter expression &#x60;&lt;field&gt;&lt;operator&gt;&lt;value&gt;&#x60;, e.g. &#x60;product&#x3D;STANDARD&#x60; or &#x60;createdAt&gt;&#x3D;2026-01-01&#x60;. Operators: &#x60;&#x3D;&#x60;, &#x60;!&#x3D;&#x60;, &#x60;&lt;&#x60;, &#x60;&lt;&#x3D;&#x60;, &#x60;&gt;&#x60;, &#x60;&gt;&#x3D;&#x60;, &#x60;~&#x60; (contains). Use &#x60;|&#x60; for OR on one field, e.g. &#x60;status&#x3D;INITIALIZED|CREATED&#x60;. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching). Allowed fields: see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching#filterable-fields). | [optional] |
| **filter_operator** | **string**| How multiple filters are combined: &#x60;AND&#x60; (default) or &#x60;OR&#x60;. | [optional] [default to &#39;AND&#39;] |
| **total** | **bool**| Set to &#x60;true&#x60; to include the total number of results. | [optional] [default to false] |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetQuotations**](../Model/ResponseGetQuotations.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `placeAQuotation()`

```php
placeAQuotation($create_quotation, $x_transport_type_parcel_is_active): \kruegge82\cargoboard\Model\ResponseCreateQuotation
```

Place a Quotation

Returns a binding price, the transit time and the delivery window for a shipment. To book it, call [Book an Order Based on a Quotation](https://docs.cargoboard.com/reference/book-an-order-based-on-a-quotation) with the returned `data.id`.  Guides: [Shipper and Consignee Information](https://docs.cargoboard.com/reference/address-fields), [Package types](https://docs.cargoboard.com/reference/lines-packagetypes-and-content), [Shipment Products](https://docs.cargoboard.com/reference/choose-transport-type), [Dangerous Goods](https://docs.cargoboard.com/reference/dangerous-goods).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\QuotationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_quotation = new \kruegge82\cargoboard\Model\CreateQuotation(); // \kruegge82\cargoboard\Model\CreateQuotation
$x_transport_type_parcel_is_active = true; // string | Set to `true` (or `1` / `yes`) to book a parcel shipment instead of freight. See [Parcel Shipments](https://docs.cargoboard.com/reference/book-parcel-shipments).

try {
    $result = $apiInstance->placeAQuotation($create_quotation, $x_transport_type_parcel_is_active);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling QuotationsApi->placeAQuotation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_quotation** | [**\kruegge82\cargoboard\Model\CreateQuotation**](../Model/CreateQuotation.md)|  | |
| **x_transport_type_parcel_is_active** | **string**| Set to &#x60;true&#x60; (or &#x60;1&#x60; / &#x60;yes&#x60;) to book a parcel shipment instead of freight. See [Parcel Shipments](https://docs.cargoboard.com/reference/book-parcel-shipments). | [optional] |

### Return type

[**\kruegge82\cargoboard\Model\ResponseCreateQuotation**](../Model/ResponseCreateQuotation.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

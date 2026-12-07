# kruegge82\cargoboard\OrdersApi

Book, retrieve, cancel and track transport orders; print labels and order confirmations.

All URIs are relative to https://api-sandbox.cargoboard.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelAnOrder()**](OrdersApi.md#cancelAnOrder) | **POST** /v1/orders/{id}/cancel | Cancel an Order |
| [**getAnOrder()**](OrdersApi.md#getAnOrder) | **GET** /v1/orders/{id} | Get an Order |
| [**getOrders()**](OrdersApi.md#getOrders) | **GET** /v1/orders | List orders |
| [**getTrackingInformationForAnOrder()**](OrdersApi.md#getTrackingInformationForAnOrder) | **GET** /v1/orders/{id}/tracking | Get tracking information for an Order |
| [**placeAnOrder()**](OrdersApi.md#placeAnOrder) | **POST** /v1/orders | Place an Order |
| [**printConfirmationForAnOrder()**](OrdersApi.md#printConfirmationForAnOrder) | **GET** /v1/orders/{id}/print-confirmation | Print confirmation for an Order |
| [**printShipmentLabelForAnOrder()**](OrdersApi.md#printShipmentLabelForAnOrder) | **GET** /v1/orders/{id}/print-shipment-labels | Print shipment label for an Order |


## `cancelAnOrder()`

```php
cancelAnOrder($id): \kruegge82\cargoboard\Model\ResponseCancelOrder
```

Cancel an Order

Cancels an order. `data.status` in the response is `ACCEPTED` if the order is cancelled (or was already cancelled), or `REJECTED` if it cannot be cancelled in its current state.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Order ID (`data.id`) or Cargoboard shipment reference (`data.reference`).

try {
    $result = $apiInstance->cancelAnOrder($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->cancelAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order ID (&#x60;data.id&#x60;) or Cargoboard shipment reference (&#x60;data.reference&#x60;). | |

### Return type

[**\kruegge82\cargoboard\Model\ResponseCancelOrder**](../Model/ResponseCancelOrder.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnOrder()`

```php
getAnOrder($id): \kruegge82\cargoboard\Model\ResponseGetOrder
```

Get an Order

Returns a single order.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Order ID (`data.id`) or Cargoboard shipment reference (`data.reference`).

try {
    $result = $apiInstance->getAnOrder($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->getAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order ID (&#x60;data.id&#x60;) or Cargoboard shipment reference (&#x60;data.reference&#x60;). | |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetOrder**](../Model/ResponseGetOrder.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOrders()`

```php
getOrders($take, $cursor, $order_by, $filter, $filter_operator, $total): \kruegge82\cargoboard\Model\ResponseGetOrdersForCustomer
```

List orders

Returns your orders as a paginated list. Supports paging, sorting and filtering. The `links` array contains `next` / `previous` page links — see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$take = 56; // int | Number of results per page (max. 50). Required.
$cursor = 3.4; // float | Cursor for the next page — take the value from the previous response.
$order_by = array('order_by_example'); // string[] | Sort order: `sequence` (ascending, default) or `-sequence` (descending). Other values return `422`.
$filter = array('filter_example'); // string[] | Filter expression `<field><operator><value>`, e.g. `product=STANDARD` or `createdAt>=2026-01-01`. Operators: `=`, `!=`, `<`, `<=`, `>`, `>=`, `~` (contains). Use `|` for OR on one field, e.g. `status=INITIALIZED|CREATED`. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching). Allowed fields: see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching#filterable-fields).
$filter_operator = 'AND'; // string | How multiple filters are combined: `AND` (default) or `OR`.
$total = false; // bool | Set to `true` to include the total number of results.

try {
    $result = $apiInstance->getOrders($take, $cursor, $order_by, $filter, $filter_operator, $total);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->getOrders: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **take** | **int**| Number of results per page (max. 50). Required. | |
| **cursor** | **float**| Cursor for the next page — take the value from the previous response. | [optional] |
| **order_by** | [**string[]**](../Model/string.md)| Sort order: &#x60;sequence&#x60; (ascending, default) or &#x60;-sequence&#x60; (descending). Other values return &#x60;422&#x60;. | [optional] |
| **filter** | [**string[]**](../Model/string.md)| Filter expression &#x60;&lt;field&gt;&lt;operator&gt;&lt;value&gt;&#x60;, e.g. &#x60;product&#x3D;STANDARD&#x60; or &#x60;createdAt&gt;&#x3D;2026-01-01&#x60;. Operators: &#x60;&#x3D;&#x60;, &#x60;!&#x3D;&#x60;, &#x60;&lt;&#x60;, &#x60;&lt;&#x3D;&#x60;, &#x60;&gt;&#x60;, &#x60;&gt;&#x3D;&#x60;, &#x60;~&#x60; (contains). Use &#x60;|&#x60; for OR on one field, e.g. &#x60;status&#x3D;INITIALIZED|CREATED&#x60;. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching). Allowed fields: see [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching#filterable-fields). | [optional] |
| **filter_operator** | **string**| How multiple filters are combined: &#x60;AND&#x60; (default) or &#x60;OR&#x60;. | [optional] [default to &#39;AND&#39;] |
| **total** | **bool**| Set to &#x60;true&#x60; to include the total number of results. | [optional] [default to false] |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetOrdersForCustomer**](../Model/ResponseGetOrdersForCustomer.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTrackingInformationForAnOrder()`

```php
getTrackingInformationForAnOrder($id): \kruegge82\cargoboard\Model\ResponseGetTrackingData
```

Get tracking information for an Order

Returns the tracking information of an order. For real-time updates, use the [Track & Trace webhook](https://docs.cargoboard.com/reference/track-trace-shipment-status).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Order ID (`data.id`) or Cargoboard shipment reference (`data.reference`).

try {
    $result = $apiInstance->getTrackingInformationForAnOrder($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->getTrackingInformationForAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order ID (&#x60;data.id&#x60;) or Cargoboard shipment reference (&#x60;data.reference&#x60;). | |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetTrackingData**](../Model/ResponseGetTrackingData.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `placeAnOrder()`

```php
placeAnOrder($create_order, $x_transport_type_parcel_is_active): \kruegge82\cargoboard\Model\ResponseCreateOrder
```

Place an Order

Books a transport order. The response contains the order ID (`data.id`), the Cargoboard shipment reference (`data.reference`), the price and links for follow-up actions such as labels, confirmation, tracking and cancellation.  **Production:** every order is executed and billed — test in the [sandbox](https://docs.cargoboard.com/reference/test-and-production-system) first.  Guides: [Shipper and Consignee Information](https://docs.cargoboard.com/reference/address-fields), [Package types](https://docs.cargoboard.com/reference/lines-packagetypes-and-content), [Shipment Products](https://docs.cargoboard.com/reference/choose-transport-type), [Dangerous Goods](https://docs.cargoboard.com/reference/dangerous-goods).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_order = new \kruegge82\cargoboard\Model\CreateOrder(); // \kruegge82\cargoboard\Model\CreateOrder
$x_transport_type_parcel_is_active = true; // string | Set to `true` (or `1` / `yes`) to book a parcel shipment instead of freight. See [Parcel Shipments](https://docs.cargoboard.com/reference/book-parcel-shipments).

try {
    $result = $apiInstance->placeAnOrder($create_order, $x_transport_type_parcel_is_active);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->placeAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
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

## `printConfirmationForAnOrder()`

```php
printConfirmationForAnOrder($id): string
```

Print confirmation for an Order

Returns the order confirmation as a PDF. Available for orders with status `CREATED`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Order ID (`data.id`) or Cargoboard shipment reference (`data.reference`).

try {
    $result = $apiInstance->printConfirmationForAnOrder($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->printConfirmationForAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order ID (&#x60;data.id&#x60;) or Cargoboard shipment reference (&#x60;data.reference&#x60;). | |

### Return type

**string**

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/pdf`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `printShipmentLabelForAnOrder()`

```php
printShipmentLabelForAnOrder($id, $format): string
```

Print shipment label for an Order

Returns the shipping labels of an order as a PDF.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\OrdersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Order ID (`data.id`) or Cargoboard shipment reference (`data.reference`).
$format = 'format_example'; // string | Label format: `A4` or `A6`. Default: `A4`, for parcel shipments `A6`.

try {
    $result = $apiInstance->printShipmentLabelForAnOrder($id, $format);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OrdersApi->printShipmentLabelForAnOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Order ID (&#x60;data.id&#x60;) or Cargoboard shipment reference (&#x60;data.reference&#x60;). | |
| **format** | **string**| Label format: &#x60;A4&#x60; or &#x60;A6&#x60;. Default: &#x60;A4&#x60;, for parcel shipments &#x60;A6&#x60;. | [optional] |

### Return type

**string**

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/pdf`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

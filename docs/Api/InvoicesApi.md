# kruegge82\cargoboard\InvoicesApi

List your invoices and download them as PDF.

All URIs are relative to https://api-sandbox.cargoboard.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getInvoices()**](InvoicesApi.md#getInvoices) | **GET** /v1/invoices | List invoices |
| [**printsInvoicePdfDocument()**](InvoicesApi.md#printsInvoicePdfDocument) | **GET** /v1/invoices/{id}/pdf | Get invoice PDF |


## `getInvoices()`

```php
getInvoices($take, $cursor, $order_by, $filter, $total): \kruegge82\cargoboard\Model\ResponseGetInvoices
```

List invoices

Returns your invoices as a paginated list. Supports paging, sorting and filtering.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$take = 56; // int | Number of results per page (max. 50). Required.
$cursor = 3.4; // float | Cursor for the next page — take the value from the previous response.
$order_by = array('order_by_example'); // string[] | Sort order: `sequence` (ascending, default) or `-sequence` (descending). Other values return `422`.
$filter = array('filter_example'); // string[] | Filter expression `<field><operator><value>`, e.g. `isPaid=false` or `dueDate<2026-12-01`. Several filters are combined with AND. Filterable fields: `id`, `documentNumber`, `documentId`, `documentAmount`, `isDocumentCompleted`, `documentCompletedAt`, `isDocumentCancelled`, `documentCancelledAt`, `isDocumentSent`, `documentSentAt`, `isDone`, `dueDate`, `dueInDays`, `isPaid`, `paidAt`, `paymentAmount`, `paymentCurrency`, `createdAt`, `updatedAt`. Text values that look like numbers must be quoted, e.g. `documentNumber=\"2026000001\"`. `~` (contains) only works on `id` and `documentNumber`. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching).
$total = false; // bool | Set to `true` to include the total number of results.

try {
    $result = $apiInstance->getInvoices($take, $cursor, $order_by, $filter, $total);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->getInvoices: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **take** | **int**| Number of results per page (max. 50). Required. | |
| **cursor** | **float**| Cursor for the next page — take the value from the previous response. | [optional] |
| **order_by** | [**string[]**](../Model/string.md)| Sort order: &#x60;sequence&#x60; (ascending, default) or &#x60;-sequence&#x60; (descending). Other values return &#x60;422&#x60;. | [optional] |
| **filter** | [**string[]**](../Model/string.md)| Filter expression &#x60;&lt;field&gt;&lt;operator&gt;&lt;value&gt;&#x60;, e.g. &#x60;isPaid&#x3D;false&#x60; or &#x60;dueDate&lt;2026-12-01&#x60;. Several filters are combined with AND. Filterable fields: &#x60;id&#x60;, &#x60;documentNumber&#x60;, &#x60;documentId&#x60;, &#x60;documentAmount&#x60;, &#x60;isDocumentCompleted&#x60;, &#x60;documentCompletedAt&#x60;, &#x60;isDocumentCancelled&#x60;, &#x60;documentCancelledAt&#x60;, &#x60;isDocumentSent&#x60;, &#x60;documentSentAt&#x60;, &#x60;isDone&#x60;, &#x60;dueDate&#x60;, &#x60;dueInDays&#x60;, &#x60;isPaid&#x60;, &#x60;paidAt&#x60;, &#x60;paymentAmount&#x60;, &#x60;paymentCurrency&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;. Text values that look like numbers must be quoted, e.g. &#x60;documentNumber&#x3D;\&quot;2026000001\&quot;&#x60;. &#x60;~&#x60; (contains) only works on &#x60;id&#x60; and &#x60;documentNumber&#x60;. See [Filtering and Searching](https://docs.cargoboard.com/reference/filtering-and-searching). | [optional] |
| **total** | **bool**| Set to &#x60;true&#x60; to include the total number of results. | [optional] [default to false] |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetInvoices**](../Model/ResponseGetInvoices.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `printsInvoicePdfDocument()`

```php
printsInvoicePdfDocument($id): string
```

Get invoice PDF

Returns an invoice as a PDF.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\InvoicesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Invoice ID (`id` from [List invoices](https://docs.cargoboard.com/reference/get-invoices)).

try {
    $result = $apiInstance->printsInvoicePdfDocument($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InvoicesApi->printsInvoicePdfDocument: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Invoice ID (&#x60;id&#x60; from [List invoices](https://docs.cargoboard.com/reference/get-invoices)). | |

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

# kruegge82\cargoboard\DangerousGoodsApi

Look up ADR master data for dangerous goods by UN number.

All URIs are relative to https://api-sandbox.cargoboard.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getDangerousGoodAdrDataByUnNumber()**](DangerousGoodsApi.md#getDangerousGoodAdrDataByUnNumber) | **GET** /v1/dangerous-goods/un-numbers/{unNumber} | Get dangerous goods ADR data by UN number |


## `getDangerousGoodAdrDataByUnNumber()`

```php
getDangerousGoodAdrDataByUnNumber($un_number): \kruegge82\cargoboard\Model\ResponseGetDangerousGoodAdrData
```

Get dangerous goods ADR data by UN number

Returns ADR master data for a UN number. A UN number can apply to several packing groups — the response contains one entry per packing group in `entries`, each with its own classification, hazard labels, tunnel restriction and LQ/EQ data. Pick the entry that matches your packing group and use it to fill the `dangerousGoods` fields of your quotation or order — see [Dangerous Goods](https://docs.cargoboard.com/reference/dangerous-goods).  If the data for a UN number is not available yet, the API returns `202` and fetches it in the background — retry after a short while. Limit: 20 requests per minute.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: X-API-KEY
$config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKey('X-API-KEY', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = kruegge82\cargoboard\Configuration::getDefaultConfiguration()->setApiKeyPrefix('X-API-KEY', 'Bearer');


$apiInstance = new kruegge82\cargoboard\Api\DangerousGoodsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$un_number = 3480; // string | UN number with 1–4 digits, e.g. `3480`.

try {
    $result = $apiInstance->getDangerousGoodAdrDataByUnNumber($un_number);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DangerousGoodsApi->getDangerousGoodAdrDataByUnNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **un_number** | **string**| UN number with 1–4 digits, e.g. &#x60;3480&#x60;. | |

### Return type

[**\kruegge82\cargoboard\Model\ResponseGetDangerousGoodAdrData**](../Model/ResponseGetDangerousGoodAdrData.md)

### Authorization

[X-API-KEY](../../README.md#X-API-KEY)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

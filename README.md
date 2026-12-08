# OpenAPIClient-php

Get binding freight prices, book shipments, print labels, track orders and retrieve invoices.

**Authentication:** send your API key in the `X-API-KEY` header. Your production key works in the sandbox and in production. Request a key from Patrick at [api@cargoboard.com](mailto:api@cargoboard.com) — he replies quickly.

Guides and examples: [docs.cargoboard.com](https://docs.cargoboard.com)

For more information, please visit [https://cargoboard.com/](https://cargoboard.com/).

## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/OpenAPIClient-php/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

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

## API Endpoints

All URIs are relative to *https://api-sandbox.cargoboard.com*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*DangerousGoodsApi* | [**getDangerousGoodAdrDataByUnNumber**](docs/Api/DangerousGoodsApi.md#getdangerousgoodadrdatabyunnumber) | **GET** /v1/dangerous-goods/un-numbers/{unNumber} | Get dangerous goods ADR data by UN number
*InvoicesApi* | [**getInvoices**](docs/Api/InvoicesApi.md#getinvoices) | **GET** /v1/invoices | List invoices
*InvoicesApi* | [**printsInvoicePdfDocument**](docs/Api/InvoicesApi.md#printsinvoicepdfdocument) | **GET** /v1/invoices/{id}/pdf | Get invoice PDF
*OrdersApi* | [**cancelAnOrder**](docs/Api/OrdersApi.md#cancelanorder) | **POST** /v1/orders/{id}/cancel | Cancel an Order
*OrdersApi* | [**getAnOrder**](docs/Api/OrdersApi.md#getanorder) | **GET** /v1/orders/{id} | Get an Order
*OrdersApi* | [**getOrders**](docs/Api/OrdersApi.md#getorders) | **GET** /v1/orders | List orders
*OrdersApi* | [**getTrackingInformationForAnOrder**](docs/Api/OrdersApi.md#gettrackinginformationforanorder) | **GET** /v1/orders/{id}/tracking | Get tracking information for an Order
*OrdersApi* | [**placeAnOrder**](docs/Api/OrdersApi.md#placeanorder) | **POST** /v1/orders | Place an Order
*OrdersApi* | [**printConfirmationForAnOrder**](docs/Api/OrdersApi.md#printconfirmationforanorder) | **GET** /v1/orders/{id}/print-confirmation | Print confirmation for an Order
*OrdersApi* | [**printShipmentLabelForAnOrder**](docs/Api/OrdersApi.md#printshipmentlabelforanorder) | **GET** /v1/orders/{id}/print-shipment-labels | Print shipment label for an Order
*QuotationsApi* | [**bookAnOrderBasedOnAQuotation**](docs/Api/QuotationsApi.md#bookanorderbasedonaquotation) | **POST** /v1/quotations/{id}/book | Book an Order Based on a Quotation
*QuotationsApi* | [**getAQuotation**](docs/Api/QuotationsApi.md#getaquotation) | **GET** /v1/quotations/{id} | Get a Quotation
*QuotationsApi* | [**getQuotations**](docs/Api/QuotationsApi.md#getquotations) | **GET** /v1/quotations | List quotations
*QuotationsApi* | [**placeAQuotation**](docs/Api/QuotationsApi.md#placeaquotation) | **POST** /v1/quotations | Place a Quotation

## Models

- [AddressOrder](docs/Model/AddressOrder.md)
- [AddressQuotation](docs/Model/AddressQuotation.md)
- [Barcode](docs/Model/Barcode.md)
- [CO2Emission](docs/Model/CO2Emission.md)
- [CancelOrder](docs/Model/CancelOrder.md)
- [ConsigneeOrder](docs/Model/ConsigneeOrder.md)
- [ConsigneeQuotation](docs/Model/ConsigneeQuotation.md)
- [ContactPerson](docs/Model/ContactPerson.md)
- [CostItemOrderForCustomer](docs/Model/CostItemOrderForCustomer.md)
- [CostItemProduct](docs/Model/CostItemProduct.md)
- [CostItemProductPricePartVat](docs/Model/CostItemProductPricePartVat.md)
- [CostItemQuotation](docs/Model/CostItemQuotation.md)
- [CreateLineOrder](docs/Model/CreateLineOrder.md)
- [CreateOrder](docs/Model/CreateOrder.md)
- [CreateQuotation](docs/Model/CreateQuotation.md)
- [DangerousGoodAdrData](docs/Model/DangerousGoodAdrData.md)
- [DangerousGoodAdrFlags](docs/Model/DangerousGoodAdrFlags.md)
- [DangerousGoodAdrLabels](docs/Model/DangerousGoodAdrLabels.md)
- [DangerousGoodOrder](docs/Model/DangerousGoodOrder.md)
- [DangerousGoodQuotation](docs/Model/DangerousGoodQuotation.md)
- [Delivery](docs/Model/Delivery.md)
- [DeliveryTimeSlot](docs/Model/DeliveryTimeSlot.md)
- [HateoasLink](docs/Model/HateoasLink.md)
- [Invoice](docs/Model/Invoice.md)
- [LineOrder](docs/Model/LineOrder.md)
- [LineQuotation](docs/Model/LineQuotation.md)
- [NeutralData](docs/Model/NeutralData.md)
- [OrderForCustomer](docs/Model/OrderForCustomer.md)
- [OrderId](docs/Model/OrderId.md)
- [OrderProduct](docs/Model/OrderProduct.md)
- [Price](docs/Model/Price.md)
- [Quotation](docs/Model/Quotation.md)
- [QuotationProduct](docs/Model/QuotationProduct.md)
- [QuotationProductEstimatedTimeWindow](docs/Model/QuotationProductEstimatedTimeWindow.md)
- [QuotationProductEstimatedTimeWindowPickup](docs/Model/QuotationProductEstimatedTimeWindowPickup.md)
- [ResponseCancelOrder](docs/Model/ResponseCancelOrder.md)
- [ResponseCreateOrder](docs/Model/ResponseCreateOrder.md)
- [ResponseCreateQuotation](docs/Model/ResponseCreateQuotation.md)
- [ResponseDangerousGoodsPending](docs/Model/ResponseDangerousGoodsPending.md)
- [ResponseGetDangerousGoodAdrData](docs/Model/ResponseGetDangerousGoodAdrData.md)
- [ResponseGetInvoices](docs/Model/ResponseGetInvoices.md)
- [ResponseGetOrder](docs/Model/ResponseGetOrder.md)
- [ResponseGetOrdersForCustomer](docs/Model/ResponseGetOrdersForCustomer.md)
- [ResponseGetQuotation](docs/Model/ResponseGetQuotation.md)
- [ResponseGetQuotations](docs/Model/ResponseGetQuotations.md)
- [ResponseGetTrackingData](docs/Model/ResponseGetTrackingData.md)
- [ResponseGetTrackingDataData](docs/Model/ResponseGetTrackingDataData.md)
- [Runtime](docs/Model/Runtime.md)
- [ShipperOrder](docs/Model/ShipperOrder.md)
- [ShipperQuotation](docs/Model/ShipperQuotation.md)
- [TrackingLocation](docs/Model/TrackingLocation.md)
- [TrackingLocationAddress](docs/Model/TrackingLocationAddress.md)
- [TrackingStatus](docs/Model/TrackingStatus.md)
- [TrackingStep](docs/Model/TrackingStep.md)

## Authorization

Authentication schemes defined for the API:
### X-API-KEY

- **Type**: API key
- **API key parameter name**: X-API-KEY
- **Location**: HTTP header


## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author

api@cargoboard.com

## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `1.0.6`
    - Generator version: `7.28.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`

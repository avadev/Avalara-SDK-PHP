# Avalara.SDK - the Unified Java SDK for next gen Avalara services.

Unified SDK consists of services on top of which the Avalara Compliance Cloud platform is built. These services are foundational and provide functionality such as einvoicing.

## Installation & Usage

### Requirements

PHP 7.3 and later.
Should also work with PHP 8.0 but has not been tested.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/avadev/Avalara-SDK-PHP.git"
    }
  ],
  "require": {
    "avalara/avalara_sdk": "24.12.1"
  }
}
```

Then run `composer install`

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure HTTP OAUTH2 Access Token and other config options
$config = new \Avalara\SDK\Configuration();
$config->setBearerToken('YOUR_JWT_ACCESS_TOKEN');
$config->setAppName('YOUR_APP_NAME');
$config->setEnvironment('sandbox');
$config->setMachineName('YOUR_MACHINE_NAME');
$config->setAppVersion('YOUR_APP_VERSION');

$client = new \Avalara\SDK\ApiClient($config);

$apiInstance = new \Avalara\SDK\API\EInvoicing\V1\MandatesApi($client);

$request_options = new \Avalara\SDK\API\EInvoicing\V1\GetMandatesRequest();
$request_options->setXAvalaraClient('Swagger UI; 22.7.0; Custom; 1.0'); // string | Identifies the software you are using to call this API.  For more information on the client header, see [Client Headers](https://developer.avalara.com/avatax/client-headers/) .
try {
    $result = $apiInstance->getMandates($request_options);
    print_r("Result: ". $result);
} catch (Exception $e) {
    echo 'Exception when calling AddressesApi->resolveAddressPost: ', $e->getMessage(), PHP_EOL;
}

```

## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Logging

All [PSR-3 compatible](https://www.php-fig.org/psr/psr-3/) loggers are supported by the SDK.

### Usage

Declare whichever PSR-3 logger that you desire and pass it in via the configuration object. The example below uses [Monolog](https://github.com/Seldaek/monolog)

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$config = new \Avalara\SDK\Configuration();
// Configure logger
$logger = new Logger('AddressLogger');
$logger->pushHandler(new StreamHandler(__DIR__ . '/../../app.log', Logger::DEBUG));
// Setup log options , first parameter is logRequestAndResponseBody, which can be true|false. Second parameter is the PSR-3 compatible logger.
$logOptions = new \Avalara\SDK\Utils\LogOptions(true, $logger);
$config->setLogOptions($logOptions);
$client =  new \Avalara\SDK\ApiClient($config);
```

## Documentation for API Endpoints

<a name="documentation-for-EInvoicing-V1-api-endpoints"></a>

### EInvoicing V1 API Documentation

| Class                | Method                                                                                              | HTTP request                                                    | Description                                                                                             |
| -------------------- | --------------------------------------------------------------------------------------------------- | --------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------- |
| _DataInputFieldsApi_ | [**getDataInputFields**](docs/EInvoicing/V1/DataInputFieldsApi.md#getdatainputfields)               | **GET** /data-input-fields                                      | Returns the optionality of document fields for different country mandates                               |
| _DocumentsApi_       | [**downloadDocument**](docs/EInvoicing/V1/DocumentsApi.md#downloaddocument)                         | **GET** /documents/{documentId}/$download                       | Returns a copy of the document                                                                          |
| _DocumentsApi_       | [**fetchDocuments**](docs/EInvoicing/V1/DocumentsApi.md#fetchdocuments)                             | **POST** /documents/$fetch                                      | Fetch the inbound document from a tax authority                                                         |
| _DocumentsApi_       | [**getDocumentList**](docs/EInvoicing/V1/DocumentsApi.md#getdocumentlist)                           | **GET** /documents                                              | Returns a summary of documents for a date range                                                         |
| _DocumentsApi_       | [**getDocumentStatus**](docs/EInvoicing/V1/DocumentsApi.md#getdocumentstatus)                       | **GET** /documents/{documentId}/status                          | Checks the status of a document                                                                         |
| _DocumentsApi_       | [**submitDocument**](docs/EInvoicing/V1/DocumentsApi.md#submitdocument)                             | **POST** /documents                                             | Submits a document to Avalara E-Invoicing API                                                           |
| _InteropApi_         | [**submitInteropDocument**](docs/EInvoicing/V1/InteropApi.md#submitinteropdocument)                 | **POST** /interop/documents                                     | Submit a document                                                                                       |
| _MandatesApi_        | [**getMandateDataInputFields**](docs/EInvoicing/V1/MandatesApi.md#getmandatedatainputfields)        | **GET** /mandates/{mandateId}/data-input-fields                 | Returns document field information for a country mandate, a selected document type, and its version     |
| _MandatesApi_        | [**getMandates**](docs/EInvoicing/V1/MandatesApi.md#getmandates)                                    | **GET** /mandates                                               | List country mandates that are supported by the Avalara E-Invoicing platform                            |
| _TradingPartnersApi_ | [**batchSearchParticipants**](docs/EInvoicing/V1/TradingPartnersApi.md#batchsearchparticipants)     | **POST** /trading-partners/batch-searches                       | Creates a batch search and performs a batch search in the directory for participants in the background. |
| _TradingPartnersApi_ | [**downloadBatchSearchReport**](docs/EInvoicing/V1/TradingPartnersApi.md#downloadbatchsearchreport) | **GET** /trading-partners/batch-searches/{id}/$download-results | Download batch search results in a csv file.                                                            |
| _TradingPartnersApi_ | [**getBatchSearchDetail**](docs/EInvoicing/V1/TradingPartnersApi.md#getbatchsearchdetail)           | **GET** /trading-partners/batch-searches/{id}                   | Get the batch search details for a given id.                                                            |
| _TradingPartnersApi_ | [**listBatchSearches**](docs/EInvoicing/V1/TradingPartnersApi.md#listbatchsearches)                 | **GET** /trading-partners/batch-searches                        | List all batch searches that were previously submitted.                                                 |
| _TradingPartnersApi_ | [**searchParticipants**](docs/EInvoicing/V1/TradingPartnersApi.md#searchparticipants)               | **GET** /trading-partners                                       | Returns a list of participants matching the input query.                                                |

<a name="documentation-for-models"></a>

## Documentation for Models

<a name="documentation-for-EInvoicing-V1-models"></a>

### EInvoicing V1 Model Documentation

- [Avalara\SDK\Model\EInvoicing\V1\BadDownloadRequest](docs/EInvoicing/V1/BadDownloadRequest.md)
- [Avalara\SDK\Model\EInvoicing\V1\BadRequest](docs/EInvoicing/V1/BadRequest.md)
- [Avalara\SDK\Model\EInvoicing\V1\BatchSearch](docs/EInvoicing/V1/BatchSearch.md)
- [Avalara\SDK\Model\EInvoicing\V1\BatchSearchListResponse](docs/EInvoicing/V1/BatchSearchListResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\ConditionalForField](docs/EInvoicing/V1/ConditionalForField.md)
- [Avalara\SDK\Model\EInvoicing\V1\DataInputField](docs/EInvoicing/V1/DataInputField.md)
- [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldNotUsedFor](docs/EInvoicing/V1/DataInputFieldNotUsedFor.md)
- [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldOptionalFor](docs/EInvoicing/V1/DataInputFieldOptionalFor.md)
- [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldRequiredFor](docs/EInvoicing/V1/DataInputFieldRequiredFor.md)
- [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldsResponse](docs/EInvoicing/V1/DataInputFieldsResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\DirectorySearchResponse](docs/EInvoicing/V1/DirectorySearchResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\DirectorySearchResponseValueInner](docs/EInvoicing/V1/DirectorySearchResponseValueInner.md)
- [Avalara\SDK\Model\EInvoicing\V1\DirectorySearchResponseValueInnerAddressesInner](docs/EInvoicing/V1/DirectorySearchResponseValueInnerAddressesInner.md)
- [Avalara\SDK\Model\EInvoicing\V1\DirectorySearchResponseValueInnerIdentifiersInner](docs/EInvoicing/V1/DirectorySearchResponseValueInnerIdentifiersInner.md)
- [Avalara\SDK\Model\EInvoicing\V1\DirectorySearchResponseValueInnerSupportedDocumentTypesInner](docs/EInvoicing/V1/DirectorySearchResponseValueInnerSupportedDocumentTypesInner.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentFetch](docs/EInvoicing/V1/DocumentFetch.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentFetchRequest](docs/EInvoicing/V1/DocumentFetchRequest.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentFetchRequestDataInner](docs/EInvoicing/V1/DocumentFetchRequestDataInner.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentFetchRequestMetadata](docs/EInvoicing/V1/DocumentFetchRequestMetadata.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentListResponse](docs/EInvoicing/V1/DocumentListResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentStatusResponse](docs/EInvoicing/V1/DocumentStatusResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentSubmissionError](docs/EInvoicing/V1/DocumentSubmissionError.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentSubmitResponse](docs/EInvoicing/V1/DocumentSubmitResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\DocumentSummary](docs/EInvoicing/V1/DocumentSummary.md)
- [Avalara\SDK\Model\EInvoicing\V1\ErrorResponse](docs/EInvoicing/V1/ErrorResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\ForbiddenError](docs/EInvoicing/V1/ForbiddenError.md)
- [Avalara\SDK\Model\EInvoicing\V1\InputDataFormats](docs/EInvoicing/V1/InputDataFormats.md)
- [Avalara\SDK\Model\EInvoicing\V1\InternalServerError](docs/EInvoicing/V1/InternalServerError.md)
- [Avalara\SDK\Model\EInvoicing\V1\Mandate](docs/EInvoicing/V1/Mandate.md)
- [Avalara\SDK\Model\EInvoicing\V1\MandateDataInputField](docs/EInvoicing/V1/MandateDataInputField.md)
- [Avalara\SDK\Model\EInvoicing\V1\MandateDataInputFieldNamespace](docs/EInvoicing/V1/MandateDataInputFieldNamespace.md)
- [Avalara\SDK\Model\EInvoicing\V1\MandatesResponse](docs/EInvoicing/V1/MandatesResponse.md)
- [Avalara\SDK\Model\EInvoicing\V1\NotFoundError](docs/EInvoicing/V1/NotFoundError.md)
- [Avalara\SDK\Model\EInvoicing\V1\NotUsedForField](docs/EInvoicing/V1/NotUsedForField.md)
- [Avalara\SDK\Model\EInvoicing\V1\RequiredWhenField](docs/EInvoicing/V1/RequiredWhenField.md)
- [Avalara\SDK\Model\EInvoicing\V1\StatusEvent](docs/EInvoicing/V1/StatusEvent.md)
- [Avalara\SDK\Model\EInvoicing\V1\SubmitDocumentMetadata](docs/EInvoicing/V1/SubmitDocumentMetadata.md)
- [Avalara\SDK\Model\EInvoicing\V1\SubmitInteropDocument202Response](docs/EInvoicing/V1/SubmitInteropDocument202Response.md)
- [Avalara\SDK\Model\EInvoicing\V1\WorkflowIds](docs/EInvoicing/V1/WorkflowIds.md)
<a name="documentation-for-api-endpoints"></a>
## Documentation for API Endpoints

<a name="documentation-for-EInvoicing-V1-api-endpoints"></a>
### EInvoicing V1 API Documentation

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*CodeListsApi* | [**getCodeList**](docs/EInvoicing/V1/CodeListsApi.md#getcodelist) | **GET** /codelists/{codelistId} | Retrieves a code list by ID for a specific country
*CodeListsApi* | [**getCodeListList**](docs/EInvoicing/V1/CodeListsApi.md#getcodelistlist) | **GET** /codelists | Returns a list of code lists for a specific country
*DataInputFieldsApi* | [**getDataInputFields**](docs/EInvoicing/V1/DataInputFieldsApi.md#getdatainputfields) | **GET** /data-input-fields | Returns the optionality of document fields for different country mandates
*DocumentsApi* | [**downloadDocument**](docs/EInvoicing/V1/DocumentsApi.md#downloaddocument) | **GET** /documents/{documentId}/$download | Returns a copy of the document
*DocumentsApi* | [**fetchDocuments**](docs/EInvoicing/V1/DocumentsApi.md#fetchdocuments) | **POST** /documents/$fetch | Fetch the inbound document from a tax authority
*DocumentsApi* | [**getDocumentList**](docs/EInvoicing/V1/DocumentsApi.md#getdocumentlist) | **GET** /documents | Returns a summary of documents for a date range
*DocumentsApi* | [**getDocumentStatus**](docs/EInvoicing/V1/DocumentsApi.md#getdocumentstatus) | **GET** /documents/{documentId}/status | Checks the status of a document
*DocumentsApi* | [**submitDocument**](docs/EInvoicing/V1/DocumentsApi.md#submitdocument) | **POST** /documents | Submits a document to Avalara E-Invoicing API
*InteropApi* | [**submitInteropDocument**](docs/EInvoicing/V1/InteropApi.md#submitinteropdocument) | **POST** /interop/documents | Submit a document
*MandatesApi* | [**getMandateDataInputFields**](docs/EInvoicing/V1/MandatesApi.md#getmandatedatainputfields) | **GET** /mandates/{mandateId}/data-input-fields | Returns document field information for a country mandate, a selected document type, and its version
*MandatesApi* | [**getMandates**](docs/EInvoicing/V1/MandatesApi.md#getmandates) | **GET** /mandates | List country mandates that are supported by the Avalara E-Invoicing platform
*ReportsApi* | [**downloadReport**](docs/EInvoicing/V1/ReportsApi.md#downloadreport) | **GET** /reports/{reportId}/$download | Returns a pre-signed download URL for a report
*ReportsApi* | [**getReportById**](docs/EInvoicing/V1/ReportsApi.md#getreportbyid) | **GET** /reports/{reportId}/status | Retrieves a report by its unique ID
*ReportsApi* | [**getReports**](docs/EInvoicing/V1/ReportsApi.md#getreports) | **GET** /reports | Returns a list of reports
*SubscriptionsApi* | [**createWebhookSubscription**](docs/EInvoicing/V1/SubscriptionsApi.md#createwebhooksubscription) | **POST** /webhooks/subscriptions | Create a subscription to events
*SubscriptionsApi* | [**deleteWebhookSubscription**](docs/EInvoicing/V1/SubscriptionsApi.md#deletewebhooksubscription) | **DELETE** /webhooks/subscriptions/{subscriptionId} | Unsubscribe from events
*SubscriptionsApi* | [**getWebhookSubscription**](docs/EInvoicing/V1/SubscriptionsApi.md#getwebhooksubscription) | **GET** /webhooks/subscriptions/{subscriptionId} | Get details of a subscription
*SubscriptionsApi* | [**listWebhookSubscriptions**](docs/EInvoicing/V1/SubscriptionsApi.md#listwebhooksubscriptions) | **GET** /webhooks/subscriptions | List all subscriptions
*TaxIdentifiersApi* | [**taxIdentifierSchemaByCountry**](docs/EInvoicing/V1/TaxIdentifiersApi.md#taxidentifierschemabycountry) | **GET** /tax-identifiers/schema | Returns the tax identifier request and response schema for a specific country.
*TaxIdentifiersApi* | [**validateTaxIdentifier**](docs/EInvoicing/V1/TaxIdentifiersApi.md#validatetaxidentifier) | **POST** /tax-identifiers/validate | Validates a tax identifier.
*TradingPartnersApi* | [**batchSearchParticipants**](docs/EInvoicing/V1/TradingPartnersApi.md#batchsearchparticipants) | **POST** /trading-partners/batch-searches | Handles batch search requests by uploading a file containing search parameters.
*TradingPartnersApi* | [**createTradingPartner**](docs/EInvoicing/V1/TradingPartnersApi.md#createtradingpartner) | **POST** /trading-partners | Creates a new trading partner.
*TradingPartnersApi* | [**createTradingPartnersBatch**](docs/EInvoicing/V1/TradingPartnersApi.md#createtradingpartnersbatch) | **POST** /trading-partners/batch | Creates a batch of multiple trading partners.
*TradingPartnersApi* | [**deleteTradingPartner**](docs/EInvoicing/V1/TradingPartnersApi.md#deletetradingpartner) | **DELETE** /trading-partners/{id} | Deletes a trading partner using ID.
*TradingPartnersApi* | [**downloadBatchSearchReport**](docs/EInvoicing/V1/TradingPartnersApi.md#downloadbatchsearchreport) | **GET** /trading-partners/batch-searches/{id}/$download-results | Downloads batch search results in a csv file.
*TradingPartnersApi* | [**getBatchSearchDetail**](docs/EInvoicing/V1/TradingPartnersApi.md#getbatchsearchdetail) | **GET** /trading-partners/batch-searches/{id} | Returns the batch search details using ID.
*TradingPartnersApi* | [**listBatchSearches**](docs/EInvoicing/V1/TradingPartnersApi.md#listbatchsearches) | **GET** /trading-partners/batch-searches | Lists all batch searches that were previously submitted.
*TradingPartnersApi* | [**searchParticipants**](docs/EInvoicing/V1/TradingPartnersApi.md#searchparticipants) | **GET** /trading-partners | Returns a list of participants matching the input query.
*TradingPartnersApi* | [**updateTradingPartner**](docs/EInvoicing/V1/TradingPartnersApi.md#updatetradingpartner) | **PUT** /trading-partners/{id} | Updates a trading partner using ID.

<a name="documentation-for-CrossBorder-V1-api-endpoints"></a>
### CrossBorder V1 API Documentation

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*CountryOfOriginApi* | [**predictCountryOfOrigin**](docs/CrossBorder/V1/CountryOfOriginApi.md#predictcountryoforigin) | **POST** /api/v1/trade/coo-predictions | Predict the likely country of origin for a product
*DescriptionsApi* | [**enhanceDescription**](docs/CrossBorder/V1/DescriptionsApi.md#enhancedescription) | **POST** /api/v1/trade/descriptions | Enhance a plain product description into a customs-ready one
*DutiesAndTaxesApi* | [**calculateLandedCost**](docs/CrossBorder/V1/DutiesAndTaxesApi.md#calculatelandedcost) | **POST** /api/v1/trade/calculations | Calculate duty, tax, and fees
*HSClassificationApi* | [**classifyProduct**](docs/CrossBorder/V1/HSClassificationApi.md#classifyproduct) | **POST** /api/v1/trade/hs-classifications | Classify a product description to an HS code
*PriceEstimatesApi* | [**predictPrice**](docs/CrossBorder/V1/PriceEstimatesApi.md#predictprice) | **POST** /api/v1/trade/price-predictions | Estimate a market price range for a product
*RestrictionsApi* | [**checkRestrictions**](docs/CrossBorder/V1/RestrictionsApi.md#checkrestrictions) | **POST** /api/v1/trade/restrictions | Check import prohibitions, licences, and quotas
*ScreeningsApi* | [**screenParties**](docs/CrossBorder/V1/ScreeningsApi.md#screenparties) | **POST** /api/v1/trade/screenings | Screen one or more parties against denied and restricted party lists
*TariffSearchApi* | [**searchTariffs**](docs/CrossBorder/V1/TariffSearchApi.md#searchtariffs) | **POST** /api/v1/trade/tariff-search | Get a product's duty rates, restrictions and trade-remedy orders by effective date
*WeightEstimatesApi* | [**predictWeight**](docs/CrossBorder/V1/WeightEstimatesApi.md#predictweight) | **POST** /api/v1/trade/weight-predictions | Estimate a weight range for a product

<a name="documentation-for-models"></a>
## Documentation for Models

<a name="documentation-for-EInvoicing-V1-models"></a>
### EInvoicing V1 Model Documentation

 - [Avalara\SDK\Model\EInvoicing\V1\Address](docs/EInvoicing/V1/Address.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BadDownloadRequest](docs/EInvoicing/V1/BadDownloadRequest.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BadRequest](docs/EInvoicing/V1/BadRequest.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BatchErrorDetail](docs/EInvoicing/V1/BatchErrorDetail.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BatchSearch](docs/EInvoicing/V1/BatchSearch.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BatchSearchListResponse](docs/EInvoicing/V1/BatchSearchListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\BatchSearchParticipants202Response](docs/EInvoicing/V1/BatchSearchParticipants202Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CodeListListResponse](docs/EInvoicing/V1/CodeListListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CodeListResponse](docs/EInvoicing/V1/CodeListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CodeListSummary](docs/EInvoicing/V1/CodeListSummary.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CodeListValue](docs/EInvoicing/V1/CodeListValue.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CodeListVersion](docs/EInvoicing/V1/CodeListVersion.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ConditionalForField](docs/EInvoicing/V1/ConditionalForField.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Consents](docs/EInvoicing/V1/Consents.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CreateTradingPartner201Response](docs/EInvoicing/V1/CreateTradingPartner201Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CreateTradingPartnersBatch200Response](docs/EInvoicing/V1/CreateTradingPartnersBatch200Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CreateTradingPartnersBatch200ResponseValueInner](docs/EInvoicing/V1/CreateTradingPartnersBatch200ResponseValueInner.md)
 - [Avalara\SDK\Model\EInvoicing\V1\CreateTradingPartnersBatchRequest](docs/EInvoicing/V1/CreateTradingPartnersBatchRequest.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DataInputField](docs/EInvoicing/V1/DataInputField.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldNotUsedFor](docs/EInvoicing/V1/DataInputFieldNotUsedFor.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldOptionalFor](docs/EInvoicing/V1/DataInputFieldOptionalFor.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldRequiredFor](docs/EInvoicing/V1/DataInputFieldRequiredFor.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DataInputFieldsResponse](docs/EInvoicing/V1/DataInputFieldsResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentFetch](docs/EInvoicing/V1/DocumentFetch.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentListResponse](docs/EInvoicing/V1/DocumentListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentStatusResponse](docs/EInvoicing/V1/DocumentStatusResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentSubmissionError](docs/EInvoicing/V1/DocumentSubmissionError.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentSubmitResponse](docs/EInvoicing/V1/DocumentSubmitResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\DocumentSummary](docs/EInvoicing/V1/DocumentSummary.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ErrorResponse](docs/EInvoicing/V1/ErrorResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\EventId](docs/EInvoicing/V1/EventId.md)
 - [Avalara\SDK\Model\EInvoicing\V1\EventMessage](docs/EInvoicing/V1/EventMessage.md)
 - [Avalara\SDK\Model\EInvoicing\V1\EventPayload](docs/EInvoicing/V1/EventPayload.md)
 - [Avalara\SDK\Model\EInvoicing\V1\EventSubscription](docs/EInvoicing/V1/EventSubscription.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Extension](docs/EInvoicing/V1/Extension.md)
 - [Avalara\SDK\Model\EInvoicing\V1\FetchDocumentsRequest](docs/EInvoicing/V1/FetchDocumentsRequest.md)
 - [Avalara\SDK\Model\EInvoicing\V1\FetchDocumentsRequestDataInner](docs/EInvoicing/V1/FetchDocumentsRequestDataInner.md)
 - [Avalara\SDK\Model\EInvoicing\V1\FetchDocumentsRequestMetadata](docs/EInvoicing/V1/FetchDocumentsRequestMetadata.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ForbiddenError](docs/EInvoicing/V1/ForbiddenError.md)
 - [Avalara\SDK\Model\EInvoicing\V1\HmacSignature](docs/EInvoicing/V1/HmacSignature.md)
 - [Avalara\SDK\Model\EInvoicing\V1\HmacSignatureValue](docs/EInvoicing/V1/HmacSignatureValue.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Id](docs/EInvoicing/V1/Id.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Identifier](docs/EInvoicing/V1/Identifier.md)
 - [Avalara\SDK\Model\EInvoicing\V1\InputDataFormats](docs/EInvoicing/V1/InputDataFormats.md)
 - [Avalara\SDK\Model\EInvoicing\V1\InternalServerError](docs/EInvoicing/V1/InternalServerError.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Mandate](docs/EInvoicing/V1/Mandate.md)
 - [Avalara\SDK\Model\EInvoicing\V1\MandateDataInputField](docs/EInvoicing/V1/MandateDataInputField.md)
 - [Avalara\SDK\Model\EInvoicing\V1\MandateDataInputFieldNamespace](docs/EInvoicing/V1/MandateDataInputFieldNamespace.md)
 - [Avalara\SDK\Model\EInvoicing\V1\MandatesResponse](docs/EInvoicing/V1/MandatesResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\NotFoundError](docs/EInvoicing/V1/NotFoundError.md)
 - [Avalara\SDK\Model\EInvoicing\V1\NotUsedForField](docs/EInvoicing/V1/NotUsedForField.md)
 - [Avalara\SDK\Model\EInvoicing\V1\OutputDataFormats](docs/EInvoicing/V1/OutputDataFormats.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Pagination](docs/EInvoicing/V1/Pagination.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ReportDownloadResponse](docs/EInvoicing/V1/ReportDownloadResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ReportItem](docs/EInvoicing/V1/ReportItem.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ReportListResponse](docs/EInvoicing/V1/ReportListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\RequiredWhenField](docs/EInvoicing/V1/RequiredWhenField.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SearchParticipants200Response](docs/EInvoicing/V1/SearchParticipants200Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\Signature](docs/EInvoicing/V1/Signature.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SignatureSignature](docs/EInvoicing/V1/SignatureSignature.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SignatureValue](docs/EInvoicing/V1/SignatureValue.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SignatureValueSignature](docs/EInvoicing/V1/SignatureValueSignature.md)
 - [Avalara\SDK\Model\EInvoicing\V1\StatusEvent](docs/EInvoicing/V1/StatusEvent.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubmitDocumentMetadata](docs/EInvoicing/V1/SubmitDocumentMetadata.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubmitInteropDocument202Response](docs/EInvoicing/V1/SubmitInteropDocument202Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubscriptionCommon](docs/EInvoicing/V1/SubscriptionCommon.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubscriptionDetail](docs/EInvoicing/V1/SubscriptionDetail.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubscriptionListResponse](docs/EInvoicing/V1/SubscriptionListResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SubscriptionRegistration](docs/EInvoicing/V1/SubscriptionRegistration.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SuccessResponse](docs/EInvoicing/V1/SuccessResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SupportedDocumentStatuses](docs/EInvoicing/V1/SupportedDocumentStatuses.md)
 - [Avalara\SDK\Model\EInvoicing\V1\SupportedDocumentTypes](docs/EInvoicing/V1/SupportedDocumentTypes.md)
 - [Avalara\SDK\Model\EInvoicing\V1\TaxIdentifierRequest](docs/EInvoicing/V1/TaxIdentifierRequest.md)
 - [Avalara\SDK\Model\EInvoicing\V1\TaxIdentifierResponse](docs/EInvoicing/V1/TaxIdentifierResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\TaxIdentifierResponseValue](docs/EInvoicing/V1/TaxIdentifierResponseValue.md)
 - [Avalara\SDK\Model\EInvoicing\V1\TaxIdentifierSchemaByCountry200Response](docs/EInvoicing/V1/TaxIdentifierSchemaByCountry200Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\TradingPartner](docs/EInvoicing/V1/TradingPartner.md)
 - [Avalara\SDK\Model\EInvoicing\V1\UpdateTradingPartner200Response](docs/EInvoicing/V1/UpdateTradingPartner200Response.md)
 - [Avalara\SDK\Model\EInvoicing\V1\ValidationError](docs/EInvoicing/V1/ValidationError.md)
 - [Avalara\SDK\Model\EInvoicing\V1\WebhookInvocation](docs/EInvoicing/V1/WebhookInvocation.md)
 - [Avalara\SDK\Model\EInvoicing\V1\WebhooksErrorInfo](docs/EInvoicing/V1/WebhooksErrorInfo.md)
 - [Avalara\SDK\Model\EInvoicing\V1\WebhooksErrorResponse](docs/EInvoicing/V1/WebhooksErrorResponse.md)
 - [Avalara\SDK\Model\EInvoicing\V1\WorkflowIds](docs/EInvoicing/V1/WorkflowIds.md)


<a name="documentation-for-CrossBorder-V1-models"></a>
### CrossBorder V1 Model Documentation

 - [Avalara\SDK\Model\CrossBorder\V1\CalculationRequest](docs/CrossBorder/V1/CalculationRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CalculationRequestItem](docs/CrossBorder/V1/CalculationRequestItem.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CalculationResponse](docs/CrossBorder/V1/CalculationResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CalculationResponseItem](docs/CrossBorder/V1/CalculationResponseItem.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ClassificationPrediction](docs/CrossBorder/V1/ClassificationPrediction.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ClassificationRequest](docs/CrossBorder/V1/ClassificationRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ClassificationResponse](docs/CrossBorder/V1/ClassificationResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\Commodity](docs/CrossBorder/V1/Commodity.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CooPrediction](docs/CrossBorder/V1/CooPrediction.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CooPredictionRequest](docs/CrossBorder/V1/CooPredictionRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CooPredictionResponse](docs/CrossBorder/V1/CooPredictionResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\CostComponent](docs/CrossBorder/V1/CostComponent.md)
 - [Avalara\SDK\Model\CrossBorder\V1\DescriptionEnhanceRequest](docs/CrossBorder/V1/DescriptionEnhanceRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\DescriptionEnhanceResponse](docs/CrossBorder/V1/DescriptionEnhanceResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\PricePredictionRequest](docs/CrossBorder/V1/PricePredictionRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\PricePredictionResponse](docs/CrossBorder/V1/PricePredictionResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\PriceRange](docs/CrossBorder/V1/PriceRange.md)
 - [Avalara\SDK\Model\CrossBorder\V1\Problem](docs/CrossBorder/V1/Problem.md)
 - [Avalara\SDK\Model\CrossBorder\V1\RegionCode](docs/CrossBorder/V1/RegionCode.md)
 - [Avalara\SDK\Model\CrossBorder\V1\Restriction](docs/CrossBorder/V1/Restriction.md)
 - [Avalara\SDK\Model\CrossBorder\V1\RestrictionRequest](docs/CrossBorder/V1/RestrictionRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\RestrictionResponse](docs/CrossBorder/V1/RestrictionResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningAddress](docs/CrossBorder/V1/ScreeningAddress.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningDecision](docs/CrossBorder/V1/ScreeningDecision.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningMatch](docs/CrossBorder/V1/ScreeningMatch.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningParty](docs/CrossBorder/V1/ScreeningParty.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningRequest](docs/CrossBorder/V1/ScreeningRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningResponse](docs/CrossBorder/V1/ScreeningResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\ScreeningResult](docs/CrossBorder/V1/ScreeningResult.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchCvdAdd](docs/CrossBorder/V1/TariffSearchCvdAdd.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchDuty](docs/CrossBorder/V1/TariffSearchDuty.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchExemption](docs/CrossBorder/V1/TariffSearchExemption.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchFtaRate](docs/CrossBorder/V1/TariffSearchFtaRate.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRate](docs/CrossBorder/V1/TariffSearchPunitiveRate.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRelief](docs/CrossBorder/V1/TariffSearchPunitiveRelief.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchRate](docs/CrossBorder/V1/TariffSearchRate.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchRequest](docs/CrossBorder/V1/TariffSearchRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchRestriction](docs/CrossBorder/V1/TariffSearchRestriction.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchSection232Material](docs/CrossBorder/V1/TariffSearchSection232Material.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSearchSection232Parameters](docs/CrossBorder/V1/TariffSearchSection232Parameters.md)
 - [Avalara\SDK\Model\CrossBorder\V1\TariffSnapshot](docs/CrossBorder/V1/TariffSnapshot.md)
 - [Avalara\SDK\Model\CrossBorder\V1\Weight](docs/CrossBorder/V1/Weight.md)
 - [Avalara\SDK\Model\CrossBorder\V1\WeightPredictionRequest](docs/CrossBorder/V1/WeightPredictionRequest.md)
 - [Avalara\SDK\Model\CrossBorder\V1\WeightPredictionResponse](docs/CrossBorder/V1/WeightPredictionResponse.md)
 - [Avalara\SDK\Model\CrossBorder\V1\WeightRange](docs/CrossBorder/V1/WeightRange.md)

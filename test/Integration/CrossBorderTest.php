<?php

namespace Avalara\SDK\Test\Integration;

use PHPUnit\Framework\TestCase;
use Dotenv\Dotenv;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Avalara\SDK\ApiClient;
use Avalara\SDK\ApiException;
use Avalara\SDK\Configuration;
use Avalara\SDK\ObjectSerializer;
use Avalara\SDK\Utils\LogOptions;
use Avalara\SDK\API\CrossBorder\V1\CountryOfOriginApi;
use Avalara\SDK\API\CrossBorder\V1\DescriptionsApi;
use Avalara\SDK\API\CrossBorder\V1\DutiesAndTaxesApi;
use Avalara\SDK\API\CrossBorder\V1\HSClassificationApi;
use Avalara\SDK\API\CrossBorder\V1\PriceEstimatesApi;
use Avalara\SDK\API\CrossBorder\V1\RestrictionsApi;
use Avalara\SDK\API\CrossBorder\V1\ScreeningsApi;
use Avalara\SDK\API\CrossBorder\V1\TariffSearchApi;
use Avalara\SDK\API\CrossBorder\V1\WeightEstimatesApi;
use Avalara\SDK\API\CrossBorder\V1\CalculateLandedCostRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\CheckRestrictionsRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\ClassifyProductRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\EnhanceDescriptionRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\PredictCountryOfOriginRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\PredictPriceRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\PredictWeightRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\ScreenPartiesRequestSdk;
use Avalara\SDK\API\CrossBorder\V1\SearchTariffsRequestSdk;
use Avalara\SDK\Model\CrossBorder\V1\CalculationRequest;
use Avalara\SDK\Model\CrossBorder\V1\ClassificationRequest;
use Avalara\SDK\Model\CrossBorder\V1\CooPredictionRequest;
use Avalara\SDK\Model\CrossBorder\V1\DescriptionEnhanceRequest;
use Avalara\SDK\Model\CrossBorder\V1\PricePredictionRequest;
use Avalara\SDK\Model\CrossBorder\V1\RestrictionRequest;
use Avalara\SDK\Model\CrossBorder\V1\ScreeningRequest;
use Avalara\SDK\Model\CrossBorder\V1\TariffSearchRequest;
use Avalara\SDK\Model\CrossBorder\V1\WeightPredictionRequest;

/**
 * Integration tests for the Cross-Border Trade API (CrossBorder V1).
 *
 * Requires BEARER_TOKEN_CROSSBORDER. CROSSBORDER_ENVIRONMENT selects the target
 * (sandbox | qa | dev | production) and defaults to sandbox.
 *
 * Note: each *RequestSdk class lives in its API class's file, so the API is
 * constructed before the request object to let the autoloader find it.
 */
class CrossBorderTest extends TestCase
{
    private const AVALARA_CLIENT = 'SdkIntegrationTests; 1.0';

    private static $client;

    public static function setUpBeforeClass(): void
    {
        Dotenv::createUnsafeImmutable(getcwd())->safeLoad();

        $config = new Configuration();
        $logger = new Logger('CrossBorderLogger');
        $logger->pushHandler(new StreamHandler(__DIR__ . '/../../app.log', Logger::DEBUG));
        $config->setLogOptions(new LogOptions(true, $logger));
        $config->setBearerToken(getenv('BEARER_TOKEN_CROSSBORDER'));
        $config->appName = 'testApplication';
        $config->appVersion = '1.0';
        $config->machineName = 'localhost';
        $config->environment = strtolower(getenv('CROSSBORDER_ENVIRONMENT') ?: 'sandbox');

        self::$client = new ApiClient($config);
    }

    /** Builds a request model from its JSON form, the same way the SDK deserializes responses. */
    private static function model(string $class, array $body)
    {
        return ObjectSerializer::deserialize(json_decode(json_encode($body)), $class);
    }

    /** Sets the common headers on a *RequestSdk object. */
    private static function withHeaders($request)
    {
        $request->setXCorrelationId(self::uuid());
        $request->setXAvalaraClient(self::AVALARA_CLIENT);
        return $request;
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    private static function address(): array
    {
        return ['addressRaw' => '10 Example Square, London, EC2A 1AF', 'countryCode' => 'GB'];
    }

    public function testClassifyProduct()
    {
        $api = new HSClassificationApi(self::$client);
        $request = self::withHeaders(new ClassifyProductRequestSdk());
        $request->setClassificationRequest(self::model(ClassificationRequest::class, [
            'title' => 'Cotton dress',
            'description' => "Women's sleeveless knee-length dress, 95% cotton, knitted jersey",
            'destinationCountry' => 'US',
            'categoryPaths' => ['Apparel > Women > Dresses'],
        ]));

        $result = $api->classifyProduct($request);

        $this->assertSame('US', $result->getDestinationCountry());
        $this->assertNotEmpty($result->getPredictions());
    }

    public function testCalculateLandedCost()
    {
        $api = new DutiesAndTaxesApi(self::$client);
        $request = self::withHeaders(new CalculateLandedCostRequestSdk());
        $request->setCalculationRequest(self::model(CalculationRequest::class, [
            'destinationCountry' => 'US',
            'destinationRegion' => 'NY',
            'shipFrom' => 'CN',
            'currency' => 'USD',
            'shippingCost' => '25.00',
            'items' => [[
                'hsCode' => '8471300100',
                'quantity' => 1,
                'unitValue' => '899.00',
                'countryOfOrigin' => 'CN',
                'commodity' => ['title' => 'Laptop'],
            ]],
        ]));

        $result = $api->calculateLandedCost($request);

        $this->assertSame('USD', $result->getCurrency());
        $this->assertNotEmpty($result->getItems());
        $this->assertNotNull($result->getCostComponents());
    }

    public function testCheckRestrictions()
    {
        $api = new RestrictionsApi(self::$client);
        $request = self::withHeaders(new CheckRestrictionsRequestSdk());
        $request->setRestrictionRequest(self::model(RestrictionRequest::class, [
            'destinationCountry' => 'US',
            'countryOfOrigin' => 'IN',
            'hsCode' => '0306170041',
            'commodity' => ['title' => 'Frozen peeled farmed whiteleg shrimp'],
        ]));

        $result = $api->checkRestrictions($request);

        $this->assertNotNull($result->getRestrictions());
    }

    public function testScreenParties()
    {
        $api = new ScreeningsApi(self::$client);
        $request = self::withHeaders(new ScreenPartiesRequestSdk());
        $request->setScreeningRequest(self::model(ScreeningRequest::class, [
            'parties' => [
                ['name' => 'Oliver Carter', 'partyType' => 'person', 'country' => 'GB', 'addresses' => [self::address()]],
                ['name' => 'Example Logistics Ltd', 'partyType' => 'org', 'country' => 'GB', 'addresses' => [self::address()]],
            ],
        ]));

        $result = $api->screenParties($request);

        $this->assertNotNull($result->getDecision());
        $this->assertCount(2, $result->getResults());
    }

    public function testPredictCountryOfOrigin()
    {
        $api = new CountryOfOriginApi(self::$client);
        $request = self::withHeaders(new PredictCountryOfOriginRequestSdk());
        $request->setCooPredictionRequest(self::model(CooPredictionRequest::class, [
            'commodity' => [
                'title' => 'Espresso machine',
                'description' => 'Electric pump espresso machine, 15 bar, with steam wand, household use',
            ],
        ]));

        $result = $api->predictCountryOfOrigin($request);

        $this->assertNotEmpty($result->getPredictions());
    }

    public function testPredictPrice()
    {
        $api = new PriceEstimatesApi(self::$client);
        $request = self::withHeaders(new PredictPriceRequestSdk());
        $request->setPricePredictionRequest(self::model(PricePredictionRequest::class, [
            'commodity' => [
                'title' => 'Wireless earbuds',
                'description' => 'True wireless Bluetooth earbuds with charging case and noise cancellation',
            ],
            'destinationCountry' => 'US',
            'currency' => 'USD',
        ]));

        $result = $api->predictPrice($request);

        $this->assertSame('USD', $result->getCurrency());
        $this->assertNotNull($result->getPriceRange()->getMin());
        $this->assertNotNull($result->getPriceRange()->getMax());
    }

    public function testPredictWeight()
    {
        $api = new WeightEstimatesApi(self::$client);
        $request = self::withHeaders(new PredictWeightRequestSdk());
        $request->setWeightPredictionRequest(self::model(WeightPredictionRequest::class, [
            'commodity' => ['title' => 'Laptop', 'description' => '14-inch laptop with aluminum chassis'],
            'unit' => 'kg',
        ]));

        $result = $api->predictWeight($request);

        $this->assertSame('kg', $result->getUnit());
        $this->assertNotNull($result->getWeightRange());
    }

    public function testEnhanceDescription()
    {
        $api = new DescriptionsApi(self::$client);
        $request = self::withHeaders(new EnhanceDescriptionRequestSdk());
        $request->setDescriptionEnhanceRequest(self::model(DescriptionEnhanceRequest::class, [
            'title' => 'Cotton dress',
            'description' => 'dress cotton womens knee length',
        ]));

        $result = $api->enhanceDescription($request);

        $this->assertNotEmpty($result->getEnhancedDescription());
    }

    public function testSearchTariffs()
    {
        $api = new TariffSearchApi(self::$client);
        $request = self::withHeaders(new SearchTariffsRequestSdk());
        $request->setTariffSearchRequest(self::model(TariffSearchRequest::class, [
            'shipFrom' => 'VN',
            'destinationCountry' => 'MY',
            'countryOfOrigin' => 'VN',
            'hsCode' => '7210702900',
            'title' => 'Coated steel sheet',
        ]));

        $result = $api->searchTariffs($request);

        $this->assertNotEmpty($result);
        $this->assertSame('MY', $result[0]->getDestinationCountry());
    }

    public function testSearchTariffsReversedDateWindowReturns400()
    {
        $api = new TariffSearchApi(self::$client);
        $request = self::withHeaders(new SearchTariffsRequestSdk());
        $request->setTariffSearchRequest(self::model(TariffSearchRequest::class, [
            'shipFrom' => 'CN',
            'destinationCountry' => 'US',
            'hsCode' => '8471300100',
            'startDate' => '2026-06-01',
            'endDate' => '2026-01-01',
        ]));

        try {
            $api->searchTariffs($request);
            $this->fail('Expected an ApiException for a reversed date window');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->getCode());
        }
    }
}

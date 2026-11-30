<?php
/**
 * CalculationRequest
 *
 * PHP version 7.3
 *
 * @category Class
 * @package  Avalara\SDK
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/*
 * AvaTax Software Development Kit for PHP
 *
 * (c) 2004-2025 Avalara, Inc.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * Avalara Cross-Border Trade API
 *
 * The Avalara Cross-Border Trade API lets you build trade compliance into your own systems.  Nine cross-border trade compliance capabilities — classification, landed cost, restrictions, denied-party screening, country-of-origin / price / weight estimates, description enhancement, and tariff search — all under `/api/v1/trade/`.  ## Endpoint shapes  Each capability is exposed once, as **`POST {resource}`** (for example `POST /api/v1/trade/hs-classifications`). Every call is stateless compute: no resource is created, addressed, or retrievable. Errors are always RFC 9457 `application/problem+json`.  ## Authentication  Every request must be authenticated, for an account that has the Cross-Border Trade API enabled. Two mechanisms are supported:  - **License Key**, recommended for server-to-server integrations. Send your Account ID and a   License Key: `Authorization: Basic <Base64Encoded(AccountID:LicenseKey)>`. See `licenseKey`. - Bearer Token Authentication with an Avalara Identity access token:   `Authorization: Bearer <token>`. See `bearerAuth`.  All requests must be sent over HTTPS. Credentials are environment-specific: sandbox credentials do not work against production. Missing or invalid credentials return `401`; valid credentials for an account without access return `403`.  ### License Key  - A License Key is a secret generated for your Avalara account. Together with the Account   ID it identifies the account, not a person, so calls keep working when users change or   reset their passwords. - The Account ID is the 10-digit number of your Avalara account. It is shown in the   Avalara portal and in the welcome email for the account. - An account can have several named License Keys. Use a separate key per integration so   each can be replaced on its own. - A key created in sandbox (`https://sandbox.admin.avalara.com`) works only against the   sandbox server. A key created in production (`https://admin.avalara.com`) works only   against the production server.  ### How to obtain a License Key  1. Sign in to the Avalara portal for the target environment with a user that has the    **Account Admin** role. Users without it can view the list of keys but cannot create one. 2. Go to **Settings > License and API keys** and generate a new key with a descriptive name    (30 characters or fewer, for example `Trade API - checkout`). 3. Copy the key immediately. It is shown only once and cannot be retrieved later; if it is    lost, create a new key. 4. If key generation is not offered for your account, contact your Avalara account manager.  A user with the Account Admin role can also manage keys through the AvaTax REST v2 API, authenticating with username and password:  - List keys (names and dates only, never values): `GET /api/v2/accounts/{accountId}/licensekeys` - Create a named key: `POST /api/v2/accounts/{accountId}/licensekey` with body   `{\"name\": \"<key name>\"}`. The value is returned once in the response. Creating a key does   not revoke existing keys. - Delete a named key: `DELETE /api/v2/accounts/{accountId}/licensekey/{licenseKeyName}`   (URL-encode the name). - Do not call `POST /api/v2/accounts/{accountId}/resetlicensekey` unless you mean to replace   the account's default key. It invalidates that key for every integration that uses it.  The AvaTax REST hosts are `https://sandbox-rest.avatax.com` (sandbox) and `https://rest.avatax.com` (production).  ### Using and verifying the key  - Example: Account ID `1234567890` and License Key `myLicenseKey` give   `Authorization: Basic MTIzNDU2Nzg5MDpteUxpY2Vuc2VLZXk=`. - Check a key before calling the Trade API with `GET /api/v2/utilities/ping` on the AvaTax   REST host using the same header. A valid key returns `\"authenticated\": true` and   `\"authenticationType\": \"AccountIdLicenseKey\"`. - A wrong, deleted or malformed key returns `401`. - Store the License Key in a secrets manager. Never embed it in client-side code (browser or   mobile apps), commit it to source control, or write it to logs. If a key is exposed,   create a new key, switch your integration to it, then delete the exposed key.  ## Versioning  Two independent version numbers appear in this document and they are not the same thing.  - **`/api/v1/`** in the path is the *contract* version. It changes only on a breaking change,   and a new major version is served alongside the old one. - **`info.version`** is the *document* revision. It advances whenever this specification is   edited — including additive, non-breaking changes — so it moves far more often than `v1`,   but starts aligned with it (`1.0.0`) rather than carrying an unrelated release number.  There is no per-request version header or query parameter. A caller integrates against `/api/v1/`. `info.version` is editorial metadata and should not be referenced by client code.  ## Standard HTTP headers  OpenAPI forbids declaring `Accept`, `Content-Type`, and `Authorization` as `parameters` (they are expressed through `content`, `responses`, and `securitySchemes` instead), so their handling is documented here rather than repeated per operation. All of the following apply uniformly to every operation.  | Header | Direction | Handling | |---|---|---| | `Authorization` | request | Required on every operation. `Basic <Base64Encoded(AccountID:LicenseKey)>` (see `licenseKey`) or `Bearer <token>` (see `bearerAuth`). | | `Content-Type` | request | Required on `POST`. `application/json` is the only accepted request media type; anything else is rejected with `415`. | | `Accept` | request | Success is always `application/json`; errors are always `application/problem+json` regardless of `Accept`. An unsatisfiable `Accept` is rejected with `406`. | | `Accept-Encoding` | request | `gzip` and `deflate` are honoured; responses are otherwise uncompressed. | | `Accept-Language` | request | Accepted and ignored. Response text — including `message` and `title` — is English only. Country, region, and currency codes are locale-independent. | | `Accept-Charset` | request | Accepted and ignored. Responses are always UTF-8. | | `Date` | request | Accepted and ignored. Requests are not timestamp-validated; credential expiry is the only time-bound check. | | `X-Correlation-ID` | both | Optional on request, always present on response. See the parameter description. | | `X-Avalara-Client` | request | Optional caller identification for diagnostics. | | `Retry-After` | response | Present on `429` and `503`. | | `Prefer` | — | Not applicable. There is no asynchronous, partial, or minimal-return mode to select; every call is synchronous and returns its full result. | | `If-Match`, `If-None-Match`, `If-Range` | — | Not applicable. Nothing is stored, so there is no entity to version; no `ETag` or `Last-Modified` is issued and conditional requests would have nothing to compare against. |  ## Stateless  Every endpoint is stateless. No request or result is persisted, nothing is retrievable afterwards, and there are no resource identifiers. A response is the complete and only record of a call.  Consequently **no `POST` returns a `Location` header**, and none ever will. A `Location` header presupposes a created resource with a URI that can be fetched later; there is no such URI here. This is a deliberate, documented departure from the usual expectation that `POST` returns `201` plus `Location` — these operations compute, they do not create, which is also why their operation ids are not `create…`.  Callers who need an audit trail — classification rationale for a customs entry, evidence of denied-party due diligence, the basis of a duty figure — must store the request and response themselves, together with the time of the call. Nothing can be reconstructed from this API after the fact.  ## Legal scope  Results are informational. They are not a customs ruling, a compliance determination, or legal advice. The importer of record remains responsible for the accuracy of every declaration.  `coo-predictions`, `price-predictions`, and `weight-predictions` return statistical outputs, each labelled with a `basis` field, and must not supply declared values on a customs entry. Customs value must be the transaction value actually paid — not a market estimate. Origin must be substantiated by supplier documentation — not a statistical prior. A predicted weight must be replaced by a measurement before filing.
 *
 * @category   Avalara client libraries
 * @package    Avalara\SDK\API\CrossBorder\V1
 * @author     Sachin Baijal <sachin.baijal@avalara.com>
 * @author     Jonathan Wenger <jonathan.wenger@avalara.com>
 * @copyright  2004-2025 Avalara, Inc.
 * @license    https://www.apache.org/licenses/LICENSE-2.0
 * @link       https://github.com/avadev/AvaTax-REST-V3-PHP-SDK

 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Avalara\SDK\Model\CrossBorder\V1;

use \ArrayAccess;
use \Avalara\SDK\ObjectSerializer;
use \Avalara\SDK\Model\ModelInterface;
/**
 * CalculationRequest Class Doc Comment
 *
 * @category Class
 * @package  Avalara\SDK
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<TKey, TValue>
 * @template TKey int|null
 * @template TValue mixed|null
 */
class CalculationRequest implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'CalculationRequest';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'destination_country' => 'string',
        'destination_region' => '\Avalara\SDK\Model\CrossBorder\V1\RegionCode',
        'ship_from' => 'string',
        'currency' => 'string',
        'shipping_cost' => 'string',
        'handling_cost' => 'string',
        'insurance_cost' => 'string',
        'nature_type' => 'string',
        'items' => '\Avalara\SDK\Model\CrossBorder\V1\CalculationRequestItem[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'destination_country' => null,
        'destination_region' => null,
        'ship_from' => null,
        'currency' => null,
        'shipping_cost' => null,
        'handling_cost' => null,
        'insurance_cost' => null,
        'nature_type' => null,
        'items' => null
    ];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'destination_country' => 'destinationCountry',
        'destination_region' => 'destinationRegion',
        'ship_from' => 'shipFrom',
        'currency' => 'currency',
        'shipping_cost' => 'shippingCost',
        'handling_cost' => 'handlingCost',
        'insurance_cost' => 'insuranceCost',
        'nature_type' => 'natureType',
        'items' => 'items'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'destination_country' => 'setDestinationCountry',
        'destination_region' => 'setDestinationRegion',
        'ship_from' => 'setShipFrom',
        'currency' => 'setCurrency',
        'shipping_cost' => 'setShippingCost',
        'handling_cost' => 'setHandlingCost',
        'insurance_cost' => 'setInsuranceCost',
        'nature_type' => 'setNatureType',
        'items' => 'setItems'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'destination_country' => 'getDestinationCountry',
        'destination_region' => 'getDestinationRegion',
        'ship_from' => 'getShipFrom',
        'currency' => 'getCurrency',
        'shipping_cost' => 'getShippingCost',
        'handling_cost' => 'getHandlingCost',
        'insurance_cost' => 'getInsuranceCost',
        'nature_type' => 'getNatureType',
        'items' => 'getItems'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[] $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(array $data = null)
    {
        $this->container['destination_country'] = $data['destination_country'] ?? null;
        $this->container['destination_region'] = $data['destination_region'] ?? null;
        $this->container['ship_from'] = $data['ship_from'] ?? null;
        $this->container['currency'] = $data['currency'] ?? 'USD';
        $this->container['shipping_cost'] = $data['shipping_cost'] ?? null;
        $this->container['handling_cost'] = $data['handling_cost'] ?? null;
        $this->container['insurance_cost'] = $data['insurance_cost'] ?? null;
        $this->container['nature_type'] = $data['nature_type'] ?? null;
        $this->container['items'] = $data['items'] ?? null;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['destination_country'] === null) {
            $invalidProperties[] = "'destination_country' can't be null";
        }
        if (!preg_match("/^[A-Z]{2}$/", $this->container['destination_country'])) {
            $invalidProperties[] = "invalid value for 'destination_country', must be conform to the pattern /^[A-Z]{2}$/.";
        }

        if ($this->container['ship_from'] === null) {
            $invalidProperties[] = "'ship_from' can't be null";
        }
        if (!preg_match("/^[A-Z]{2}$/", $this->container['ship_from'])) {
            $invalidProperties[] = "invalid value for 'ship_from', must be conform to the pattern /^[A-Z]{2}$/.";
        }

        if ($this->container['currency'] === null) {
            $invalidProperties[] = "'currency' can't be null";
        }
        if (!preg_match("/^[A-Z]{3}$/", $this->container['currency'])) {
            $invalidProperties[] = "invalid value for 'currency', must be conform to the pattern /^[A-Z]{3}$/.";
        }

        if (!is_null($this->container['shipping_cost']) && !preg_match("/^\\d+(\\.\\d{1,4})?$/", $this->container['shipping_cost'])) {
            $invalidProperties[] = "invalid value for 'shipping_cost', must be conform to the pattern /^\\d+(\\.\\d{1,4})?$/.";
        }

        if (!is_null($this->container['handling_cost']) && !preg_match("/^\\d+(\\.\\d{1,4})?$/", $this->container['handling_cost'])) {
            $invalidProperties[] = "invalid value for 'handling_cost', must be conform to the pattern /^\\d+(\\.\\d{1,4})?$/.";
        }

        if (!is_null($this->container['insurance_cost']) && !preg_match("/^\\d+(\\.\\d{1,4})?$/", $this->container['insurance_cost'])) {
            $invalidProperties[] = "invalid value for 'insurance_cost', must be conform to the pattern /^\\d+(\\.\\d{1,4})?$/.";
        }

        if (!is_null($this->container['nature_type']) && (mb_strlen($this->container['nature_type']) > 32)) {
            $invalidProperties[] = "invalid value for 'nature_type', the character length must be smaller than or equal to 32.";
        }

        if ($this->container['items'] === null) {
            $invalidProperties[] = "'items' can't be null";
        }
        if ((count($this->container['items']) > 30)) {
            $invalidProperties[] = "invalid value for 'items', number of items must be less than or equal to 30.";
        }

        if ((count($this->container['items']) < 1)) {
            $invalidProperties[] = "invalid value for 'items', number of items must be greater than or equal to 1.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets destination_country
     *
     * @return string
     */
    public function getDestinationCountry()
    {
        return $this->container['destination_country'];
    }

    /**
     * Sets destination_country
     *
     * @param string $destination_country ISO 3166-1 alpha-2.
     *
     * @return self
     */
    public function setDestinationCountry($destination_country)
    {

        if ((!preg_match("/^[A-Z]{2}$/", $destination_country))) {
            throw new \InvalidArgumentException("invalid value for $destination_country when calling CalculationRequest., must conform to the pattern /^[A-Z]{2}$/.");
        }

        $this->container['destination_country'] = $destination_country;

        return $this;
    }

    /**
     * Gets destination_region
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\RegionCode|null
     */
    public function getDestinationRegion()
    {
        return $this->container['destination_region'];
    }

    /**
     * Sets destination_region
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\RegionCode|null $destination_region State or province of the destination. **Applies to `US` and `CA` only** — do not supply it for any other destination country: there any non-blank value is rejected with `400 invalidRequest`, and a blank one is ignored. For `US` and `CA` it must be one of that country's `RegionCode` values, matched case-insensitively; anything else — including a country-prefixed `CA-ON` — is rejected with `400 invalidDestinationRegion`, and a blank value counts as omitted.  | `destinationCountry` | `destinationRegion` | |---|---| | `CA` | **Required.** Provincial tax (GST/HST/QST) cannot be resolved without it. | | `US` | **Required.** State sales tax cannot be resolved without it. | | anything else | Must not be supplied. |  Required for both, so no US or CA calculation can silently omit sub-national tax: omitting it is rejected with `400 destinationRegionRequired` rather than returning an under-assessed total.  The US/CA requirement is enforced server-side. The schema expresses it with an `if`/`then` conditional, which some code generators silently drop — do not rely on generated clients to enforce it.
     *
     * @return self
     */
    public function setDestinationRegion($destination_region)
    {
        $this->container['destination_region'] = $destination_region;

        return $this;
    }

    /**
     * Gets ship_from
     *
     * @return string
     */
    public function getShipFrom()
    {
        return $this->container['ship_from'];
    }

    /**
     * Sets ship_from
     *
     * @param string $ship_from ISO 3166-1 alpha-2.
     *
     * @return self
     */
    public function setShipFrom($ship_from)
    {

        if ((!preg_match("/^[A-Z]{2}$/", $ship_from))) {
            throw new \InvalidArgumentException("invalid value for $ship_from when calling CalculationRequest., must conform to the pattern /^[A-Z]{2}$/.");
        }

        $this->container['ship_from'] = $ship_from;

        return $this;
    }

    /**
     * Gets currency
     *
     * @return string
     */
    public function getCurrency()
    {
        return $this->container['currency'];
    }

    /**
     * Sets currency
     *
     * @param string $currency ISO 4217. Defaults to `USD` when omitted.
     *
     * @return self
     */
    public function setCurrency($currency)
    {

        if ((!preg_match("/^[A-Z]{3}$/", $currency))) {
            throw new \InvalidArgumentException("invalid value for $currency when calling CalculationRequest., must conform to the pattern /^[A-Z]{3}$/.");
        }

        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * Gets shipping_cost
     *
     * @return string|null
     */
    public function getShippingCost()
    {
        return $this->container['shipping_cost'];
    }

    /**
     * Sets shipping_cost
     *
     * @param string|null $shipping_cost Non-negative decimal string, up to 4 decimal places.  Never a JSON number — `20.00` parses to `20`, losing scale, and float arithmetic breaks reconciliation against a broker's figures.  Negative values are rejected. No monetary field in this API is signed: declared values and shipment costs cannot be negative, and duty relief or preferential treatment is expressed as a lower rate rather than a negative cost component.
     *
     * @return self
     */
    public function setShippingCost($shipping_cost)
    {

        if (!is_null($shipping_cost) && (!preg_match("/^\\d+(\\.\\d{1,4})?$/", $shipping_cost))) {
            throw new \InvalidArgumentException("invalid value for $shipping_cost when calling CalculationRequest., must conform to the pattern /^\\d+(\\.\\d{1,4})?$/.");
        }

        $this->container['shipping_cost'] = $shipping_cost;

        return $this;
    }

    /**
     * Gets handling_cost
     *
     * @return string|null
     */
    public function getHandlingCost()
    {
        return $this->container['handling_cost'];
    }

    /**
     * Sets handling_cost
     *
     * @param string|null $handling_cost Non-negative decimal string, up to 4 decimal places.  Never a JSON number — `20.00` parses to `20`, losing scale, and float arithmetic breaks reconciliation against a broker's figures.  Negative values are rejected. No monetary field in this API is signed: declared values and shipment costs cannot be negative, and duty relief or preferential treatment is expressed as a lower rate rather than a negative cost component.
     *
     * @return self
     */
    public function setHandlingCost($handling_cost)
    {

        if (!is_null($handling_cost) && (!preg_match("/^\\d+(\\.\\d{1,4})?$/", $handling_cost))) {
            throw new \InvalidArgumentException("invalid value for $handling_cost when calling CalculationRequest., must conform to the pattern /^\\d+(\\.\\d{1,4})?$/.");
        }

        $this->container['handling_cost'] = $handling_cost;

        return $this;
    }

    /**
     * Gets insurance_cost
     *
     * @return string|null
     */
    public function getInsuranceCost()
    {
        return $this->container['insurance_cost'];
    }

    /**
     * Sets insurance_cost
     *
     * @param string|null $insurance_cost Non-negative decimal string, up to 4 decimal places.  Never a JSON number — `20.00` parses to `20`, losing scale, and float arithmetic breaks reconciliation against a broker's figures.  Negative values are rejected. No monetary field in this API is signed: declared values and shipment costs cannot be negative, and duty relief or preferential treatment is expressed as a lower rate rather than a negative cost component.
     *
     * @return self
     */
    public function setInsuranceCost($insurance_cost)
    {

        if (!is_null($insurance_cost) && (!preg_match("/^\\d+(\\.\\d{1,4})?$/", $insurance_cost))) {
            throw new \InvalidArgumentException("invalid value for $insurance_cost when calling CalculationRequest., must conform to the pattern /^\\d+(\\.\\d{1,4})?$/.");
        }

        $this->container['insurance_cost'] = $insurance_cost;

        return $this;
    }

    /**
     * Gets nature_type
     *
     * @return string|null
     */
    public function getNatureType()
    {
        return $this->container['nature_type'];
    }

    /**
     * Sets nature_type
     *
     * @param string|null $nature_type Optional UPU nature type of the whole shipment (code list CL136). `31` (gift) applies the destination's gift relief, and the response's `additionalInfo` gives the reason. Any other value, or none, gives the standard calculation.  Declare a shipment the recipient paid for as a sale (for example `11`), never as a gift: gift relief is only for goods sent without payment. A gift to `US` is quoted duty only, with no state sales tax.
     *
     * @return self
     */
    public function setNatureType($nature_type)
    {
        if (!is_null($nature_type) && (mb_strlen($nature_type) > 32)) {
            throw new \InvalidArgumentException('invalid length for $nature_type when calling CalculationRequest., must be smaller than or equal to 32.');
        }

        $this->container['nature_type'] = $nature_type;

        return $this;
    }

    /**
     * Gets items
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\CalculationRequestItem[]
     */
    public function getItems()
    {
        return $this->container['items'];
    }

    /**
     * Sets items
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\CalculationRequestItem[] $items A request is capped at 30 items.  Splitting a shipment across several calls does **not** produce the same result as one call: `shippingCost`, `handlingCost`, and `insuranceCost` are allocated pro-rata across the items *in that request*, so splitting changes every tax base and therefore the tax. If you must split a larger shipment, apportion the shipment-level costs across the calls yourself, in proportion to each call's goods value. Thresholds based on the shipment total, such as de minimis, can still give a different result.
     *
     * @return self
     */
    public function setItems($items)
    {

        if ((count($items) > 30)) {
            throw new \InvalidArgumentException('invalid value for $items when calling CalculationRequest., number of items must be less than or equal to 30.');
        }
        if ((count($items) < 1)) {
            throw new \InvalidArgumentException('invalid length for $items when calling CalculationRequest., number of items must be greater than or equal to 1.');
        }
        $this->container['items'] = $items;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer $offset Offset
     *
     * @return boolean
     */
    public function offsetExists($offset):bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer $offset Offset
     *
     * @return mixed|null
     */
    public function offsetGet($offset):mixed
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value):void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer $offset Offset
     *
     * @return void
     */
    public function offsetUnset($offset):void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    public function jsonSerialize():mixed
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString():string
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue():string
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}



<?php
/**
 * TariffSearchRequest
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
 * TariffSearchRequest Class Doc Comment
 *
 * @category Class
 * @description One product&#39;s lane and tariff code. Every rule on these fields is applied by the compliance engine, not by schema validation here: a malformed request is a &#x60;400 invalidRequest&#x60;, an unknown country or HS code a &#x60;422 unknownCountry&#x60; / &#x60;unknownHsCode&#x60;, and a lane rule (&#x60;postal&#x60; outside the US, an unmatched &#x60;ftaName&#x60;) a &#x60;422 unsupportedRoute&#x60;. &#x60;detail&#x60; names the rule.
 * @package  Avalara\SDK
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<TKey, TValue>
 * @template TKey int|null
 * @template TValue mixed|null
 */
class TariffSearchRequest implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'TariffSearchRequest';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'ship_from' => 'string',
        'destination_country' => 'string',
        'country_of_origin' => 'string',
        'hs_code' => 'string',
        'title' => 'string',
        'manufacturer_name' => 'string',
        'shipment_type' => 'string',
        'preference_program_applicable' => 'bool',
        'fta_name' => 'string',
        'section232_parameters' => '\Avalara\SDK\Model\CrossBorder\V1\TariffSearchSection232Parameters',
        'exemptions' => '\Avalara\SDK\Model\CrossBorder\V1\TariffSearchExemption[]',
        'start_date' => '\DateTime',
        'end_date' => '\DateTime'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'ship_from' => null,
        'destination_country' => null,
        'country_of_origin' => null,
        'hs_code' => null,
        'title' => null,
        'manufacturer_name' => null,
        'shipment_type' => null,
        'preference_program_applicable' => null,
        'fta_name' => null,
        'section232_parameters' => null,
        'exemptions' => null,
        'start_date' => 'date',
        'end_date' => 'date'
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
        'ship_from' => 'shipFrom',
        'destination_country' => 'destinationCountry',
        'country_of_origin' => 'countryOfOrigin',
        'hs_code' => 'hsCode',
        'title' => 'title',
        'manufacturer_name' => 'manufacturerName',
        'shipment_type' => 'shipmentType',
        'preference_program_applicable' => 'preferenceProgramApplicable',
        'fta_name' => 'ftaName',
        'section232_parameters' => 'section232Parameters',
        'exemptions' => 'exemptions',
        'start_date' => 'startDate',
        'end_date' => 'endDate'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'ship_from' => 'setShipFrom',
        'destination_country' => 'setDestinationCountry',
        'country_of_origin' => 'setCountryOfOrigin',
        'hs_code' => 'setHsCode',
        'title' => 'setTitle',
        'manufacturer_name' => 'setManufacturerName',
        'shipment_type' => 'setShipmentType',
        'preference_program_applicable' => 'setPreferenceProgramApplicable',
        'fta_name' => 'setFtaName',
        'section232_parameters' => 'setSection232Parameters',
        'exemptions' => 'setExemptions',
        'start_date' => 'setStartDate',
        'end_date' => 'setEndDate'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'ship_from' => 'getShipFrom',
        'destination_country' => 'getDestinationCountry',
        'country_of_origin' => 'getCountryOfOrigin',
        'hs_code' => 'getHsCode',
        'title' => 'getTitle',
        'manufacturer_name' => 'getManufacturerName',
        'shipment_type' => 'getShipmentType',
        'preference_program_applicable' => 'getPreferenceProgramApplicable',
        'fta_name' => 'getFtaName',
        'section232_parameters' => 'getSection232Parameters',
        'exemptions' => 'getExemptions',
        'start_date' => 'getStartDate',
        'end_date' => 'getEndDate'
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

    const SHIPMENT_TYPE_POSTAL = 'postal';
    const SHIPMENT_TYPE_COURIER = 'courier';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getShipmentTypeAllowableValues()
    {
        return [
            self::SHIPMENT_TYPE_POSTAL,
            self::SHIPMENT_TYPE_COURIER,
        ];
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
        $this->container['ship_from'] = $data['ship_from'] ?? null;
        $this->container['destination_country'] = $data['destination_country'] ?? null;
        $this->container['country_of_origin'] = $data['country_of_origin'] ?? null;
        $this->container['hs_code'] = $data['hs_code'] ?? null;
        $this->container['title'] = $data['title'] ?? null;
        $this->container['manufacturer_name'] = $data['manufacturer_name'] ?? null;
        $this->container['shipment_type'] = $data['shipment_type'] ?? null;
        $this->container['preference_program_applicable'] = $data['preference_program_applicable'] ?? null;
        $this->container['fta_name'] = $data['fta_name'] ?? null;
        $this->container['section232_parameters'] = $data['section232_parameters'] ?? null;
        $this->container['exemptions'] = $data['exemptions'] ?? null;
        $this->container['start_date'] = $data['start_date'] ?? null;
        $this->container['end_date'] = $data['end_date'] ?? null;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['ship_from'] === null) {
            $invalidProperties[] = "'ship_from' can't be null";
        }
        if ($this->container['destination_country'] === null) {
            $invalidProperties[] = "'destination_country' can't be null";
        }
        if ($this->container['hs_code'] === null) {
            $invalidProperties[] = "'hs_code' can't be null";
        }
        if (!is_null($this->container['title']) && (mb_strlen($this->container['title']) > 1000)) {
            $invalidProperties[] = "invalid value for 'title', the character length must be smaller than or equal to 1000.";
        }

        if (!is_null($this->container['manufacturer_name']) && (mb_strlen($this->container['manufacturer_name']) > 1000)) {
            $invalidProperties[] = "invalid value for 'manufacturer_name', the character length must be smaller than or equal to 1000.";
        }

        $allowedValues = $this->getShipmentTypeAllowableValues();
        if (!is_null($this->container['shipment_type']) && !in_array($this->container['shipment_type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'shipment_type', must be one of '%s'",
                $this->container['shipment_type'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['fta_name']) && (mb_strlen($this->container['fta_name']) > 200)) {
            $invalidProperties[] = "invalid value for 'fta_name', the character length must be smaller than or equal to 200.";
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
     * @param string $ship_from ISO 3166-1 alpha-2 country the goods are exported from.
     *
     * @return self
     */
    public function setShipFrom($ship_from)
    {
        $this->container['ship_from'] = $ship_from;

        return $this;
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
     * @param string $destination_country ISO 3166-1 alpha-2 country of import. Must be a country with a tariff schedule; `US` when `shipmentType` is `postal`.
     *
     * @return self
     */
    public function setDestinationCountry($destination_country)
    {
        $this->container['destination_country'] = $destination_country;

        return $this;
    }

    /**
     * Gets country_of_origin
     *
     * @return string|null
     */
    public function getCountryOfOrigin()
    {
        return $this->container['country_of_origin'];
    }

    /**
     * Sets country_of_origin
     *
     * @param string|null $country_of_origin Optional. ISO 3166-1 alpha-2 country of manufacture.
     *
     * @return self
     */
    public function setCountryOfOrigin($country_of_origin)
    {
        $this->container['country_of_origin'] = $country_of_origin;

        return $this;
    }

    /**
     * Gets hs_code
     *
     * @return string
     */
    public function getHsCode()
    {
        return $this->container['hs_code'];
    }

    /**
     * Sets hs_code
     *
     * @param string $hs_code The destination's national tariff code, 6 to 20 digits. Separators such as dots are removed. The code must exist in the destination's schedule at the length that schedule uses (10 digits for the US): a 6-digit subheading, or a national code the destination does not have, is `422 unknownHsCode`.
     *
     * @return self
     */
    public function setHsCode($hs_code)
    {
        $this->container['hs_code'] = $hs_code;

        return $this;
    }

    /**
     * Gets title
     *
     * @return string|null
     */
    public function getTitle()
    {
        return $this->container['title'];
    }

    /**
     * Sets title
     *
     * @param string|null $title Optional. The product name.
     *
     * @return self
     */
    public function setTitle($title)
    {
        if (!is_null($title) && (mb_strlen($title) > 1000)) {
            throw new \InvalidArgumentException('invalid length for $title when calling TariffSearchRequest., must be smaller than or equal to 1000.');
        }

        $this->container['title'] = $title;

        return $this;
    }

    /**
     * Gets manufacturer_name
     *
     * @return string|null
     */
    public function getManufacturerName()
    {
        return $this->container['manufacturer_name'];
    }

    /**
     * Sets manufacturer_name
     *
     * @param string|null $manufacturer_name Optional. Echoed back unchanged; it does not affect the result. CVD/ADD rates are often producer-specific, and `cvds`/`adds` list every order for the lane with its own `manufacturerName`, so pick the row for your producer, or the \"ALL COMPANIES\" row if none matches.
     *
     * @return self
     */
    public function setManufacturerName($manufacturer_name)
    {
        if (!is_null($manufacturer_name) && (mb_strlen($manufacturer_name) > 1000)) {
            throw new \InvalidArgumentException('invalid length for $manufacturer_name when calling TariffSearchRequest., must be smaller than or equal to 1000.');
        }

        $this->container['manufacturer_name'] = $manufacturer_name;

        return $this;
    }

    /**
     * Gets shipment_type
     *
     * @return string|null
     */
    public function getShipmentType()
    {
        return $this->container['shipment_type'];
    }

    /**
     * Sets shipment_type
     *
     * @param string|null $shipment_type Optional, with no default. `postal` (US imports only) applies US inbound postal duty treatment: punitive duties only, no CVD/ADD or FTA. `courier`, or omitting the field, applies standard duty treatment.
     *
     * @return self
     */
    public function setShipmentType($shipment_type)
    {
        $allowedValues = $this->getShipmentTypeAllowableValues();
        if (!is_null($shipment_type) && !in_array($shipment_type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'shipment_type', must be one of '%s'",
                    $shipment_type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['shipment_type'] = $shipment_type;

        return $this;
    }

    /**
     * Gets preference_program_applicable
     *
     * @return bool|null
     */
    public function getPreferenceProgramApplicable()
    {
        return $this->container['preference_program_applicable'];
    }

    /**
     * Sets preference_program_applicable
     *
     * @param bool|null $preference_program_applicable Optional. When `true`, the top-level `effectiveRate` is only the selected preferential (FTA) rate: the rate for `ftaName` if given, otherwise the lowest percentage FTA rate. The full duty breakdown is still returned. Ignored for `postal`.
     *
     * @return self
     */
    public function setPreferenceProgramApplicable($preference_program_applicable)
    {
        $this->container['preference_program_applicable'] = $preference_program_applicable;

        return $this;
    }

    /**
     * Gets fta_name
     *
     * @return string|null
     */
    public function getFtaName()
    {
        return $this->container['fta_name'];
    }

    /**
     * Sets fta_name
     *
     * @param string|null $fta_name Optional, and read only when `preferenceProgramApplicable` is `true`. A name that matches none of the product's FTA rates is a `422 unsupportedRoute`.
     *
     * @return self
     */
    public function setFtaName($fta_name)
    {
        if (!is_null($fta_name) && (mb_strlen($fta_name) > 200)) {
            throw new \InvalidArgumentException('invalid length for $fta_name when calling TariffSearchRequest., must be smaller than or equal to 200.');
        }

        $this->container['fta_name'] = $fta_name;

        return $this;
    }

    /**
     * Gets section232_parameters
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\TariffSearchSection232Parameters|null
     */
    public function getSection232Parameters()
    {
        return $this->container['section232_parameters'];
    }

    /**
     * Sets section232_parameters
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\TariffSearchSection232Parameters|null $section232_parameters section232_parameters
     *
     * @return self
     */
    public function setSection232Parameters($section232_parameters)
    {
        $this->container['section232_parameters'] = $section232_parameters;

        return $this;
    }

    /**
     * Gets exemptions
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\TariffSearchExemption[]|null
     */
    public function getExemptions()
    {
        return $this->container['exemptions'];
    }

    /**
     * Sets exemptions
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\TariffSearchExemption[]|null $exemptions Optional. Punitive-duty exemptions claimed, each a flag named for its Chapter 99 provision. A claim only satisfies the exemption's claim requirement; whether it applies still depends on the exemption's own rules.
     *
     * @return self
     */
    public function setExemptions($exemptions)
    {
        $this->container['exemptions'] = $exemptions;

        return $this;
    }

    /**
     * Gets start_date
     *
     * @return \DateTime|null
     */
    public function getStartDate()
    {
        return $this->container['start_date'];
    }

    /**
     * Sets start_date
     *
     * @param \DateTime|null $start_date Optional. The first effective date to search, `YYYY-MM-DD`; the first snapshot is the one in effect on this date. Defaults to today. Omit both dates for a single snapshot at today's rates.
     *
     * @return self
     */
    public function setStartDate($start_date)
    {
        $this->container['start_date'] = $start_date;

        return $this;
    }

    /**
     * Gets end_date
     *
     * @return \DateTime|null
     */
    public function getEndDate()
    {
        return $this->container['end_date'];
    }

    /**
     * Sets end_date
     *
     * @param \DateTime|null $end_date Optional. The last effective date to search, `YYYY-MM-DD`. Defaults to today. Must not be before `startDate` (`400 invalidRequest`). The response adds a snapshot for each date after `startDate`, up to this one, on which the tariff engine reports a change.
     *
     * @return self
     */
    public function setEndDate($end_date)
    {
        $this->container['end_date'] = $end_date;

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



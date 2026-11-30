<?php
/**
 * TariffSearchPunitiveRate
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
 * TariffSearchPunitiveRate Class Doc Comment
 *
 * @category Class
 * @package  Avalara\SDK
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<TKey, TValue>
 * @template TKey int|null
 * @template TValue mixed|null
 */
class TariffSearchPunitiveRate implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'TariffSearchPunitiveRate';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'rate' => '\Avalara\SDK\Model\CrossBorder\V1\TariffSearchRate',
        'applies_under_deminimis' => 'bool',
        'hs_code99' => 'string',
        'rate_label' => 'string',
        'description' => 'string',
        'applicability' => 'string',
        'calculation_method' => 'string',
        'stackable' => 'bool',
        'tax_on_tax' => 'bool',
        'notes' => 'string',
        'reliefs' => '\Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRelief[]'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'rate' => null,
        'applies_under_deminimis' => null,
        'hs_code99' => null,
        'rate_label' => null,
        'description' => null,
        'applicability' => null,
        'calculation_method' => null,
        'stackable' => null,
        'tax_on_tax' => null,
        'notes' => null,
        'reliefs' => null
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
        'rate' => 'rate',
        'applies_under_deminimis' => 'appliesUnderDeminimis',
        'hs_code99' => 'hsCode99',
        'rate_label' => 'rateLabel',
        'description' => 'description',
        'applicability' => 'applicability',
        'calculation_method' => 'calculationMethod',
        'stackable' => 'stackable',
        'tax_on_tax' => 'taxOnTax',
        'notes' => 'notes',
        'reliefs' => 'reliefs'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'rate' => 'setRate',
        'applies_under_deminimis' => 'setAppliesUnderDeminimis',
        'hs_code99' => 'setHsCode99',
        'rate_label' => 'setRateLabel',
        'description' => 'setDescription',
        'applicability' => 'setApplicability',
        'calculation_method' => 'setCalculationMethod',
        'stackable' => 'setStackable',
        'tax_on_tax' => 'setTaxOnTax',
        'notes' => 'setNotes',
        'reliefs' => 'setReliefs'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'rate' => 'getRate',
        'applies_under_deminimis' => 'getAppliesUnderDeminimis',
        'hs_code99' => 'getHsCode99',
        'rate_label' => 'getRateLabel',
        'description' => 'getDescription',
        'applicability' => 'getApplicability',
        'calculation_method' => 'getCalculationMethod',
        'stackable' => 'getStackable',
        'tax_on_tax' => 'getTaxOnTax',
        'notes' => 'getNotes',
        'reliefs' => 'getReliefs'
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

    const CALCULATION_METHOD_ADDITIVE = 'ADDITIVE';
    const CALCULATION_METHOD_COMPOUNDED = 'COMPOUNDED';
    const CALCULATION_METHOD_OVERRIDE = 'OVERRIDE';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getCalculationMethodAllowableValues()
    {
        return [
            self::CALCULATION_METHOD_ADDITIVE,
            self::CALCULATION_METHOD_COMPOUNDED,
            self::CALCULATION_METHOD_OVERRIDE,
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
        $this->container['rate'] = $data['rate'] ?? null;
        $this->container['applies_under_deminimis'] = $data['applies_under_deminimis'] ?? null;
        $this->container['hs_code99'] = $data['hs_code99'] ?? null;
        $this->container['rate_label'] = $data['rate_label'] ?? null;
        $this->container['description'] = $data['description'] ?? null;
        $this->container['applicability'] = $data['applicability'] ?? null;
        $this->container['calculation_method'] = $data['calculation_method'] ?? null;
        $this->container['stackable'] = $data['stackable'] ?? null;
        $this->container['tax_on_tax'] = $data['tax_on_tax'] ?? null;
        $this->container['notes'] = $data['notes'] ?? null;
        $this->container['reliefs'] = $data['reliefs'] ?? null;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getCalculationMethodAllowableValues();
        if (!is_null($this->container['calculation_method']) && !in_array($this->container['calculation_method'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'calculation_method', must be one of '%s'",
                $this->container['calculation_method'],
                implode("', '", $allowedValues)
            );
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
     * Gets rate
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\TariffSearchRate|null
     */
    public function getRate()
    {
        return $this->container['rate'];
    }

    /**
     * Sets rate
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\TariffSearchRate|null $rate rate
     *
     * @return self
     */
    public function setRate($rate)
    {
        $this->container['rate'] = $rate;

        return $this;
    }

    /**
     * Gets applies_under_deminimis
     *
     * @return bool|null
     */
    public function getAppliesUnderDeminimis()
    {
        return $this->container['applies_under_deminimis'];
    }

    /**
     * Sets applies_under_deminimis
     *
     * @param bool|null $applies_under_deminimis applies_under_deminimis
     *
     * @return self
     */
    public function setAppliesUnderDeminimis($applies_under_deminimis)
    {
        $this->container['applies_under_deminimis'] = $applies_under_deminimis;

        return $this;
    }

    /**
     * Gets hs_code99
     *
     * @return string|null
     */
    public function getHsCode99()
    {
        return $this->container['hs_code99'];
    }

    /**
     * Sets hs_code99
     *
     * @param string|null $hs_code99 The Chapter 99 code for this punitive duty.
     *
     * @return self
     */
    public function setHsCode99($hs_code99)
    {
        $this->container['hs_code99'] = $hs_code99;

        return $this;
    }

    /**
     * Gets rate_label
     *
     * @return string|null
     */
    public function getRateLabel()
    {
        return $this->container['rate_label'];
    }

    /**
     * Sets rate_label
     *
     * @param string|null $rate_label rate_label
     *
     * @return self
     */
    public function setRateLabel($rate_label)
    {
        $this->container['rate_label'] = $rate_label;

        return $this;
    }

    /**
     * Gets description
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
     * Sets description
     *
     * @param string|null $description description
     *
     * @return self
     */
    public function setDescription($description)
    {
        $this->container['description'] = $description;

        return $this;
    }

    /**
     * Gets applicability
     *
     * @return string|null
     */
    public function getApplicability()
    {
        return $this->container['applicability'];
    }

    /**
     * Sets applicability
     *
     * @param string|null $applicability The duty types this punitive rate applies to.
     *
     * @return self
     */
    public function setApplicability($applicability)
    {
        $this->container['applicability'] = $applicability;

        return $this;
    }

    /**
     * Gets calculation_method
     *
     * @return string|null
     */
    public function getCalculationMethod()
    {
        return $this->container['calculation_method'];
    }

    /**
     * Sets calculation_method
     *
     * @param string|null $calculation_method calculation_method
     *
     * @return self
     */
    public function setCalculationMethod($calculation_method)
    {
        $allowedValues = $this->getCalculationMethodAllowableValues();
        if (!is_null($calculation_method) && !in_array($calculation_method, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'calculation_method', must be one of '%s'",
                    $calculation_method,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['calculation_method'] = $calculation_method;

        return $this;
    }

    /**
     * Gets stackable
     *
     * @return bool|null
     */
    public function getStackable()
    {
        return $this->container['stackable'];
    }

    /**
     * Sets stackable
     *
     * @param bool|null $stackable Applied on top of all other duty components.
     *
     * @return self
     */
    public function setStackable($stackable)
    {
        $this->container['stackable'] = $stackable;

        return $this;
    }

    /**
     * Gets tax_on_tax
     *
     * @return bool|null
     */
    public function getTaxOnTax()
    {
        return $this->container['tax_on_tax'];
    }

    /**
     * Sets tax_on_tax
     *
     * @param bool|null $tax_on_tax Compounded rather than added.
     *
     * @return self
     */
    public function setTaxOnTax($tax_on_tax)
    {
        $this->container['tax_on_tax'] = $tax_on_tax;

        return $this;
    }

    /**
     * Gets notes
     *
     * @return string|null
     */
    public function getNotes()
    {
        return $this->container['notes'];
    }

    /**
     * Sets notes
     *
     * @param string|null $notes How the rate was derived, for example from `section232Parameters`.
     *
     * @return self
     */
    public function setNotes($notes)
    {
        $this->container['notes'] = $notes;

        return $this;
    }

    /**
     * Gets reliefs
     *
     * @return \Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRelief[]|null
     */
    public function getReliefs()
    {
        return $this->container['reliefs'];
    }

    /**
     * Sets reliefs
     *
     * @param \Avalara\SDK\Model\CrossBorder\V1\TariffSearchPunitiveRelief[]|null $reliefs Exemptions or overrides evaluated for this line. Present only when one was.
     *
     * @return self
     */
    public function setReliefs($reliefs)
    {
        $this->container['reliefs'] = $reliefs;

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



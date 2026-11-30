<?php
/**
 * Restriction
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
 * Restriction Class Doc Comment
 *
 * @category Class
 * @package  Avalara\SDK
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<TKey, TValue>
 * @template TKey int|null
 * @template TValue mixed|null
 */
class Restriction implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'Restriction';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'type' => 'string',
        'regulation' => 'string',
        'description' => 'string',
        'authority' => 'string',
        'reference' => 'string',
        'record_type' => 'string',
        'pga_code' => 'string',
        'program_code2' => 'string',
        'program_label1' => 'string',
        'program_label2' => 'string',
        'pga_applicability' => 'string',
        'why_selected' => 'string',
        'what_could_change' => 'string',
        'when_apply' => 'string',
        'when_do_not_apply' => 'string',
        'questions_to_ask' => 'string',
        'importer_action' => 'string',
        'pga_notes' => 'string',
        'risk_level' => 'string',
        'sector' => 'string'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'type' => null,
        'regulation' => null,
        'description' => null,
        'authority' => null,
        'reference' => 'uri',
        'record_type' => null,
        'pga_code' => null,
        'program_code2' => null,
        'program_label1' => null,
        'program_label2' => null,
        'pga_applicability' => null,
        'why_selected' => null,
        'what_could_change' => null,
        'when_apply' => null,
        'when_do_not_apply' => null,
        'questions_to_ask' => null,
        'importer_action' => null,
        'pga_notes' => null,
        'risk_level' => null,
        'sector' => null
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
        'type' => 'type',
        'regulation' => 'regulation',
        'description' => 'description',
        'authority' => 'authority',
        'reference' => 'reference',
        'record_type' => 'recordType',
        'pga_code' => 'pgaCode',
        'program_code2' => 'programCode2',
        'program_label1' => 'programLabel1',
        'program_label2' => 'programLabel2',
        'pga_applicability' => 'pgaApplicability',
        'why_selected' => 'whySelected',
        'what_could_change' => 'whatCouldChange',
        'when_apply' => 'whenApply',
        'when_do_not_apply' => 'whenDoNotApply',
        'questions_to_ask' => 'questionsToAsk',
        'importer_action' => 'importerAction',
        'pga_notes' => 'pgaNotes',
        'risk_level' => 'riskLevel',
        'sector' => 'sector'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'type' => 'setType',
        'regulation' => 'setRegulation',
        'description' => 'setDescription',
        'authority' => 'setAuthority',
        'reference' => 'setReference',
        'record_type' => 'setRecordType',
        'pga_code' => 'setPgaCode',
        'program_code2' => 'setProgramCode2',
        'program_label1' => 'setProgramLabel1',
        'program_label2' => 'setProgramLabel2',
        'pga_applicability' => 'setPgaApplicability',
        'why_selected' => 'setWhySelected',
        'what_could_change' => 'setWhatCouldChange',
        'when_apply' => 'setWhenApply',
        'when_do_not_apply' => 'setWhenDoNotApply',
        'questions_to_ask' => 'setQuestionsToAsk',
        'importer_action' => 'setImporterAction',
        'pga_notes' => 'setPgaNotes',
        'risk_level' => 'setRiskLevel',
        'sector' => 'setSector'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'type' => 'getType',
        'regulation' => 'getRegulation',
        'description' => 'getDescription',
        'authority' => 'getAuthority',
        'reference' => 'getReference',
        'record_type' => 'getRecordType',
        'pga_code' => 'getPgaCode',
        'program_code2' => 'getProgramCode2',
        'program_label1' => 'getProgramLabel1',
        'program_label2' => 'getProgramLabel2',
        'pga_applicability' => 'getPgaApplicability',
        'why_selected' => 'getWhySelected',
        'what_could_change' => 'getWhatCouldChange',
        'when_apply' => 'getWhenApply',
        'when_do_not_apply' => 'getWhenDoNotApply',
        'questions_to_ask' => 'getQuestionsToAsk',
        'importer_action' => 'getImporterAction',
        'pga_notes' => 'getPgaNotes',
        'risk_level' => 'getRiskLevel',
        'sector' => 'getSector'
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

    const TYPE_IMPORT = 'import';
    const TYPE_EXPORT = 'export';
    const REGULATION_PROHIBITED = 'prohibited';
    const REGULATION_RESTRICTED = 'restricted';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_IMPORT,
            self::TYPE_EXPORT,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getRegulationAllowableValues()
    {
        return [
            self::REGULATION_PROHIBITED,
            self::REGULATION_RESTRICTED,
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
        $this->container['type'] = $data['type'] ?? null;
        $this->container['regulation'] = $data['regulation'] ?? null;
        $this->container['description'] = $data['description'] ?? null;
        $this->container['authority'] = $data['authority'] ?? null;
        $this->container['reference'] = $data['reference'] ?? null;
        $this->container['record_type'] = $data['record_type'] ?? null;
        $this->container['pga_code'] = $data['pga_code'] ?? null;
        $this->container['program_code2'] = $data['program_code2'] ?? null;
        $this->container['program_label1'] = $data['program_label1'] ?? null;
        $this->container['program_label2'] = $data['program_label2'] ?? null;
        $this->container['pga_applicability'] = $data['pga_applicability'] ?? null;
        $this->container['why_selected'] = $data['why_selected'] ?? null;
        $this->container['what_could_change'] = $data['what_could_change'] ?? null;
        $this->container['when_apply'] = $data['when_apply'] ?? null;
        $this->container['when_do_not_apply'] = $data['when_do_not_apply'] ?? null;
        $this->container['questions_to_ask'] = $data['questions_to_ask'] ?? null;
        $this->container['importer_action'] = $data['importer_action'] ?? null;
        $this->container['pga_notes'] = $data['pga_notes'] ?? null;
        $this->container['risk_level'] = $data['risk_level'] ?? null;
        $this->container['sector'] = $data['sector'] ?? null;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getTypeAllowableValues();
        if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type', must be one of '%s'",
                $this->container['type'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['regulation'] === null) {
            $invalidProperties[] = "'regulation' can't be null";
        }
        $allowedValues = $this->getRegulationAllowableValues();
        if (!is_null($this->container['regulation']) && !in_array($this->container['regulation'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'regulation', must be one of '%s'",
                $this->container['regulation'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['description'] === null) {
            $invalidProperties[] = "'description' can't be null";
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
     * Gets type
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param string|null $type Direction of trade the control applies to: `import` for a control on goods entering the destination, `export` for one on goods leaving the origin. Omitted when the source does not say. Severity is not carried here — see `regulation`.
     *
     * @return self
     */
    public function setType($type)
    {
        $allowedValues = $this->getTypeAllowableValues();
        if (!is_null($type) && !in_array($type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type', must be one of '%s'",
                    $type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * Gets regulation
     *
     * @return string
     */
    public function getRegulation()
    {
        return $this->container['regulation'];
    }

    /**
     * Sets regulation
     *
     * @param string $regulation How restrictive the control is; entries are ordered by it.  - `prohibited` — the goods cannot be imported on any terms; the shipment is   blocked. - `restricted` — the goods may be imported once a condition is met: a licence,   permit, certificate, documentation, labelling, a quota, or a PGA (Partner   Government Agency) requirement. `description` says which; `authority` names   the customs authority or agency that imposes it, and `reference` links to it.
     *
     * @return self
     */
    public function setRegulation($regulation)
    {
        $allowedValues = $this->getRegulationAllowableValues();
        if (!in_array($regulation, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'regulation', must be one of '%s'",
                    $regulation,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['regulation'] = $regulation;

        return $this;
    }

    /**
     * Gets description
     *
     * @return string
     */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
     * Sets description
     *
     * @param string $description description
     *
     * @return self
     */
    public function setDescription($description)
    {
        $this->container['description'] = $description;

        return $this;
    }

    /**
     * Gets authority
     *
     * @return string|null
     */
    public function getAuthority()
    {
        return $this->container['authority'];
    }

    /**
     * Sets authority
     *
     * @param string|null $authority Issuing or enforcing authority.
     *
     * @return self
     */
    public function setAuthority($authority)
    {
        $this->container['authority'] = $authority;

        return $this;
    }

    /**
     * Gets reference
     *
     * @return string|null
     */
    public function getReference()
    {
        return $this->container['reference'];
    }

    /**
     * Sets reference
     *
     * @param string|null $reference Link to the authoritative source.
     *
     * @return self
     */
    public function setReference($reference)
    {
        $this->container['reference'] = $reference;

        return $this;
    }

    /**
     * Gets record_type
     *
     * @return string|null
     */
    public function getRecordType()
    {
        return $this->container['record_type'];
    }

    /**
     * Sets record_type
     *
     * @param string|null $record_type The kind of record this entry is, which decides which of the detail fields below are filled — for example a PGA determination or a UFLPA (forced-labour) risk record. Not a closed list: new values may appear. An ordinary restriction is `RESTRICTION_RULE`, or has no `recordType`; treat both the same way.
     *
     * @return self
     */
    public function setRecordType($record_type)
    {
        $this->container['record_type'] = $record_type;

        return $this;
    }

    /**
     * Gets pga_code
     *
     * @return string|null
     */
    public function getPgaCode()
    {
        return $this->container['pga_code'];
    }

    /**
     * Sets pga_code
     *
     * @param string|null $pga_code The agency's own ACE flag code for this determination (for example `FD3`).
     *
     * @return self
     */
    public function setPgaCode($pga_code)
    {
        $this->container['pga_code'] = $pga_code;

        return $this;
    }

    /**
     * Gets program_code2
     *
     * @return string|null
     */
    public function getProgramCode2()
    {
        return $this->container['program_code2'];
    }

    /**
     * Sets program_code2
     *
     * @param string|null $program_code2 The agency's program code for this determination.
     *
     * @return self
     */
    public function setProgramCode2($program_code2)
    {
        $this->container['program_code2'] = $program_code2;

        return $this;
    }

    /**
     * Gets program_label1
     *
     * @return string|null
     */
    public function getProgramLabel1()
    {
        return $this->container['program_label1'];
    }

    /**
     * Sets program_label1
     *
     * @param string|null $program_label1 The agency's program name.
     *
     * @return self
     */
    public function setProgramLabel1($program_label1)
    {
        $this->container['program_label1'] = $program_label1;

        return $this;
    }

    /**
     * Gets program_label2
     *
     * @return string|null
     */
    public function getProgramLabel2()
    {
        return $this->container['program_label2'];
    }

    /**
     * Sets program_label2
     *
     * @param string|null $program_label2 A secondary program name, when the agency has one.
     *
     * @return self
     */
    public function setProgramLabel2($program_label2)
    {
        $this->container['program_label2'] = $program_label2;

        return $this;
    }

    /**
     * Gets pga_applicability
     *
     * @return string|null
     */
    public function getPgaApplicability()
    {
        return $this->container['pga_applicability'];
    }

    /**
     * Sets pga_applicability
     *
     * @param string|null $pga_applicability Whether the agency requirement applies to this product.
     *
     * @return self
     */
    public function setPgaApplicability($pga_applicability)
    {
        $this->container['pga_applicability'] = $pga_applicability;

        return $this;
    }

    /**
     * Gets why_selected
     *
     * @return string|null
     */
    public function getWhySelected()
    {
        return $this->container['why_selected'];
    }

    /**
     * Sets why_selected
     *
     * @param string|null $why_selected Why this requirement was matched to the product.
     *
     * @return self
     */
    public function setWhySelected($why_selected)
    {
        $this->container['why_selected'] = $why_selected;

        return $this;
    }

    /**
     * Gets what_could_change
     *
     * @return string|null
     */
    public function getWhatCouldChange()
    {
        return $this->container['what_could_change'];
    }

    /**
     * Sets what_could_change
     *
     * @param string|null $what_could_change What could change whether the requirement applies.
     *
     * @return self
     */
    public function setWhatCouldChange($what_could_change)
    {
        $this->container['what_could_change'] = $what_could_change;

        return $this;
    }

    /**
     * Gets when_apply
     *
     * @return string|null
     */
    public function getWhenApply()
    {
        return $this->container['when_apply'];
    }

    /**
     * Sets when_apply
     *
     * @param string|null $when_apply When the requirement applies.
     *
     * @return self
     */
    public function setWhenApply($when_apply)
    {
        $this->container['when_apply'] = $when_apply;

        return $this;
    }

    /**
     * Gets when_do_not_apply
     *
     * @return string|null
     */
    public function getWhenDoNotApply()
    {
        return $this->container['when_do_not_apply'];
    }

    /**
     * Sets when_do_not_apply
     *
     * @param string|null $when_do_not_apply When the requirement does not apply.
     *
     * @return self
     */
    public function setWhenDoNotApply($when_do_not_apply)
    {
        $this->container['when_do_not_apply'] = $when_do_not_apply;

        return $this;
    }

    /**
     * Gets questions_to_ask
     *
     * @return string|null
     */
    public function getQuestionsToAsk()
    {
        return $this->container['questions_to_ask'];
    }

    /**
     * Sets questions_to_ask
     *
     * @param string|null $questions_to_ask Questions to answer to confirm whether the requirement applies.
     *
     * @return self
     */
    public function setQuestionsToAsk($questions_to_ask)
    {
        $this->container['questions_to_ask'] = $questions_to_ask;

        return $this;
    }

    /**
     * Gets importer_action
     *
     * @return string|null
     */
    public function getImporterAction()
    {
        return $this->container['importer_action'];
    }

    /**
     * Sets importer_action
     *
     * @param string|null $importer_action What the importer must do to meet the requirement.
     *
     * @return self
     */
    public function setImporterAction($importer_action)
    {
        $this->container['importer_action'] = $importer_action;

        return $this;
    }

    /**
     * Gets pga_notes
     *
     * @return string|null
     */
    public function getPgaNotes()
    {
        return $this->container['pga_notes'];
    }

    /**
     * Sets pga_notes
     *
     * @param string|null $pga_notes Additional notes on the requirement.
     *
     * @return self
     */
    public function setPgaNotes($pga_notes)
    {
        $this->container['pga_notes'] = $pga_notes;

        return $this;
    }

    /**
     * Gets risk_level
     *
     * @return string|null
     */
    public function getRiskLevel()
    {
        return $this->container['risk_level'];
    }

    /**
     * Sets risk_level
     *
     * @param string|null $risk_level Risk level of the record, passed through as provided. Can appear on any `recordType`.
     *
     * @return self
     */
    public function setRiskLevel($risk_level)
    {
        $this->container['risk_level'] = $risk_level;

        return $this;
    }

    /**
     * Gets sector
     *
     * @return string|null
     */
    public function getSector()
    {
        return $this->container['sector'];
    }

    /**
     * Sets sector
     *
     * @param string|null $sector The industry sector the record applies to.
     *
     * @return self
     */
    public function setSector($sector)
    {
        $this->container['sector'] = $sector;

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



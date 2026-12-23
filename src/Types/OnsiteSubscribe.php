<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class OnsiteSubscribe extends JsonSerializableType
{
    /**
     * @var ?string $k The brand's publishable key (pk_...). Required here or as the k query parameter; a form that posts application/json must use the query parameter, which its CORS preflight carries.
     */
    #[JsonProperty('k')]
    public ?string $k;

    /**
     * @var ?string $listId The list to join. It must be open to signup forms (list settings); otherwise nothing happens, with the same 202.
     */
    #[JsonProperty('listId')]
    public ?string $listId;

    /**
     * @var ?string $email Checked for syntax only; 400 when it cannot be an address
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $phone Stored as E.164 where it can be made out. No SMS consent is recorded.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $firstName Filled only when the profile has none
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName Filled only when the profile has none
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?array<string, mixed> $properties Custom profile properties: at most 20 keys and 4 KB, text of at most 500 characters, numbers, booleans or lists of at most 20 texts. A key the profile already has keeps its value; reserved keys (email, phone, names, $-prefixed) are ignored. New keys join the property catalog with source form.
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'mixed'])]
    public ?array $properties;

    /**
     * @var ?string $anonymousId The snippet's anonymous id (nexmail.anonymousId()); this browser's activity is joined to the person
     */
    #[JsonProperty('anonymousId')]
    public ?string $anonymousId;

    /**
     * @var ?string $pageUrl The page the form is on; stored on the consent record without its query
     */
    #[JsonProperty('pageUrl')]
    public ?string $pageUrl;

    /**
     * @var ?string $consentText The consent wording shown next to the form
     */
    #[JsonProperty('consentText')]
    public ?string $consentText;

    /**
     * @var ?string $hp Honeypot: a form field hidden from people. Anything in it marks the post as automated, and it is dropped with the same 202.
     */
    #[JsonProperty('hp')]
    public ?string $hp;

    /**
     * @var ?string $turnstileToken Cloudflare Turnstile response token, required when the brand set up Turnstile on its key (the snippet sends it as turnstileToken). A missing or failed token is dropped with the same 202.
     */
    #[JsonProperty('turnstileToken')]
    public ?string $turnstileToken;

    /**
     * @var ?string $cfTurnstileResponse The same token under the field name Turnstile puts in a form (cf-turnstile-response); turnstileToken wins when both are sent.
     */
    #[JsonProperty('cf-turnstile-response')]
    public ?string $cfTurnstileResponse;

    /**
     * @param array{
     *   k?: ?string,
     *   listId?: ?string,
     *   email?: ?string,
     *   phone?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   properties?: ?array<string, mixed>,
     *   anonymousId?: ?string,
     *   pageUrl?: ?string,
     *   consentText?: ?string,
     *   hp?: ?string,
     *   turnstileToken?: ?string,
     *   cfTurnstileResponse?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->k = $values['k'] ?? null;
        $this->listId = $values['listId'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->properties = $values['properties'] ?? null;
        $this->anonymousId = $values['anonymousId'] ?? null;
        $this->pageUrl = $values['pageUrl'] ?? null;
        $this->consentText = $values['consentText'] ?? null;
        $this->hp = $values['hp'] ?? null;
        $this->turnstileToken = $values['turnstileToken'] ?? null;
        $this->cfTurnstileResponse = $values['cfTurnstileResponse'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

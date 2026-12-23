<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class ClickTrackingDomain extends JsonSerializableType
{
    /**
     * @var ?string $hostname The tracking host, e.g. click.mail.brand.com
     */
    #[JsonProperty('hostname')]
    public ?string $hostname;

    /**
     * @var ?string $sendingDomain The sending domain the host sits under
     */
    #[JsonProperty('sendingDomain')]
    public ?string $sendingDomain;

    /**
     * @var ?value-of<ClickTrackingDomainStatus> $status pending_dns: waiting for the CNAME. pending_cert: the certificate is issuing. verifying: waiting for the HTTPS check. active: links and opens use it. failed: gave up, or switched back to the default tracking domain. removing: being switched back. removed: no longer used
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?ClickTrackingRecord $record The one record to add, and keep in place while the domain is in use
     */
    #[JsonProperty('record')]
    public ?ClickTrackingRecord $record;

    /**
     * @var ?ClickTrackingProgress $progress
     */
    #[JsonProperty('progress')]
    public ?ClickTrackingProgress $progress;

    /**
     * @var ?value-of<ClickTrackingDomainProblem> $problem What the last check found wrong: dns_proxied (the record is proxied; set it to DNS only), caa_blocks_amazon (CAA records must allow amazon.com to issue), dns_wrong_target, https_check_failed, and so on
     */
    #[JsonProperty('problem')]
    public ?string $problem;

    /**
     * @var ?string $lastError The last error or what is still missing
     */
    #[JsonProperty('lastError')]
    public ?string $lastError;

    /**
     * @var ?string $lastCheckedAt
     */
    #[JsonProperty('lastCheckedAt')]
    public ?string $lastCheckedAt;

    /**
     * @var ?string $activatedAt
     */
    #[JsonProperty('activatedAt')]
    public ?string $activatedAt;

    /**
     * @var ?string $failedAt
     */
    #[JsonProperty('failedAt')]
    public ?string $failedAt;

    /**
     * @var ?string $createdAt
     */
    #[JsonProperty('createdAt')]
    public ?string $createdAt;

    /**
     * @param array{
     *   hostname?: ?string,
     *   sendingDomain?: ?string,
     *   status?: ?value-of<ClickTrackingDomainStatus>,
     *   record?: ?ClickTrackingRecord,
     *   progress?: ?ClickTrackingProgress,
     *   problem?: ?value-of<ClickTrackingDomainProblem>,
     *   lastError?: ?string,
     *   lastCheckedAt?: ?string,
     *   activatedAt?: ?string,
     *   failedAt?: ?string,
     *   createdAt?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->hostname = $values['hostname'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->record = $values['record'] ?? null;
        $this->progress = $values['progress'] ?? null;
        $this->problem = $values['problem'] ?? null;
        $this->lastError = $values['lastError'] ?? null;
        $this->lastCheckedAt = $values['lastCheckedAt'] ?? null;
        $this->activatedAt = $values['activatedAt'] ?? null;
        $this->failedAt = $values['failedAt'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

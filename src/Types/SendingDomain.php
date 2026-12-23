<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;
use Nexmail\Core\Types\ArrayType;

class SendingDomain extends JsonSerializableType
{
    /**
     * @var ?string $domain The domain mail is sent from, e.g. mail.yourbrand.com
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?string $fromAddress The From address, always at the domain
     */
    #[JsonProperty('fromAddress')]
    public ?string $fromAddress;

    /**
     * @var ?string $fromName The From display name
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $replyTo
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?string $mailFromDomain Custom MAIL FROM domain, send.<domain>
     */
    #[JsonProperty('mailFromDomain')]
    public ?string $mailFromDomain;

    /**
     * @var ?value-of<SendingDomainStatus> $status pending: waiting for the DNS records. verified: ready to send. failed: not found within 72 hours; verify again to restart
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?value-of<SendingDomainSendingState> $sendingState Whether the brand may send right now; auto_paused when bounce or complaint rates crossed the line
     */
    #[JsonProperty('sendingState')]
    public ?string $sendingState;

    /**
     * @var ?string $pausedReason
     */
    #[JsonProperty('pausedReason')]
    public ?string $pausedReason;

    /**
     * @var ?array<SendingDnsRecord> $records The records to add at the DNS provider, each with its status
     */
    #[JsonProperty('records'), ArrayType([SendingDnsRecord::class])]
    public ?array $records;

    /**
     * @var ?SendingDmarc $dmarc
     */
    #[JsonProperty('dmarc')]
    public ?SendingDmarc $dmarc;

    /**
     * @var ?string $lastCheckedAt ISO time of the last check
     */
    #[JsonProperty('lastCheckedAt')]
    public ?string $lastCheckedAt;

    /**
     * @var ?string $lastError What is still missing, or why verification failed
     */
    #[JsonProperty('lastError')]
    public ?string $lastError;

    /**
     * @param array{
     *   domain?: ?string,
     *   fromAddress?: ?string,
     *   fromName?: ?string,
     *   replyTo?: ?string,
     *   mailFromDomain?: ?string,
     *   status?: ?value-of<SendingDomainStatus>,
     *   sendingState?: ?value-of<SendingDomainSendingState>,
     *   pausedReason?: ?string,
     *   records?: ?array<SendingDnsRecord>,
     *   dmarc?: ?SendingDmarc,
     *   lastCheckedAt?: ?string,
     *   lastError?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->fromAddress = $values['fromAddress'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->mailFromDomain = $values['mailFromDomain'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->sendingState = $values['sendingState'] ?? null;
        $this->pausedReason = $values['pausedReason'] ?? null;
        $this->records = $values['records'] ?? null;
        $this->dmarc = $values['dmarc'] ?? null;
        $this->lastCheckedAt = $values['lastCheckedAt'] ?? null;
        $this->lastError = $values['lastError'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

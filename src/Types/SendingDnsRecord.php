<?php

namespace Nexmail\Types;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Core\Json\JsonProperty;

class SendingDnsRecord extends JsonSerializableType
{
    /**
     * @var ?value-of<SendingDnsRecordType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $name Fully qualified host name to create the record at
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $relativeName The host name without the apex, for DNS providers that want only the host part (one label too long under two-part suffixes such as .co.uk)
     */
    #[JsonProperty('relativeName')]
    public ?string $relativeName;

    /**
     * @var ?string $value Record value, exactly as it must be published (for MX, the host without the priority)
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @var ?float $priority MX priority
     */
    #[JsonProperty('priority')]
    public ?float $priority;

    /**
     * @var ?value-of<SendingDnsRecordPurpose> $purpose
     */
    #[JsonProperty('purpose')]
    public ?string $purpose;

    /**
     * @var ?bool $required False for DMARC, a recommendation that verification never waits on
     */
    #[JsonProperty('required')]
    public ?bool $required;

    /**
     * @var ?value-of<SendingDnsRecordStatus> $status As of the last check: DKIM, MX and SPF from the email provider, DMARC from a DNS lookup (verified when covered, not_checked when no record was found)
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $note A line about the record, e.g. "Covered by brand.com's DMARC record"
     */
    #[JsonProperty('note')]
    public ?string $note;

    /**
     * @param array{
     *   type?: ?value-of<SendingDnsRecordType>,
     *   name?: ?string,
     *   relativeName?: ?string,
     *   value?: ?string,
     *   priority?: ?float,
     *   purpose?: ?value-of<SendingDnsRecordPurpose>,
     *   required?: ?bool,
     *   status?: ?value-of<SendingDnsRecordStatus>,
     *   note?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->relativeName = $values['relativeName'] ?? null;
        $this->value = $values['value'] ?? null;
        $this->priority = $values['priority'] ?? null;
        $this->purpose = $values['purpose'] ?? null;
        $this->required = $values['required'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->note = $values['note'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}

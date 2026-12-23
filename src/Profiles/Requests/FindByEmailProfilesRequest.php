<?php

namespace Nexmail\Profiles\Requests;

use Nexmail\Core\Json\JsonSerializableType;

class FindByEmailProfilesRequest extends JsonSerializableType
{
    /**
     * @var string $email Exact address, matched case-insensitively
     */
    public string $email;

    /**
     * @param array{
     *   email: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
    }
}

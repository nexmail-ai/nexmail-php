<?php

namespace Nexmail\Messages\Requests;

use Nexmail\Core\Json\JsonSerializableType;
use Nexmail\Types\SendMessage;

class EstimateMessagesRequest extends JsonSerializableType
{
    /**
     * @var SendMessage $body
     */
    public SendMessage $body;

    /**
     * @param array{
     *   body: SendMessage,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->body = $values['body'];
    }
}

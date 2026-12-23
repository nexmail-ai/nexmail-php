<?php

namespace Nexmail;

use Nexmail\Exceptions\NexmailException;

class Webhook
{
    /**
     * Checks a webhook's signature and returns the event.
     *
     * @param string $rawBody The body exactly as it arrived: file_get_contents('php://input')
     * @param ?string $signature The NexMail-Signature header
     * @param string $secret The endpoint's signing secret (whsec_...)
     * @param int $toleranceSeconds How old a delivery may be
     * @return array<string, mixed>
     * @throws NexmailException when nexmail did not sign it with this secret, or it is too old
     */
    public static function verify(string $rawBody, ?string $signature, string $secret, int $toleranceSeconds = 300): array
    {
        if ($secret === '') {
            throw new NexmailException('The signing secret is empty');
        }
        if (!preg_match('/^t=(\d{1,12}),v1=([0-9a-f]{64})$/D', $signature ?? '', $m)) {
            throw new NexmailException('The NexMail-Signature header is missing or malformed');
        }
        if (!hash_equals(hash_hmac('sha256', "$m[1].$rawBody", $secret), $m[2])) {
            throw new NexmailException('The signature does not match');
        }
        if (abs(time() - (int) $m[1]) > $toleranceSeconds) {
            throw new NexmailException('The delivery is too old');
        }
        return json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
    }
}

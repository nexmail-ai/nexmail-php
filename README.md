# nexmail for PHP

Generated from the [nexmail API](https://api.nexmail.ai/public/docs). Every method is in [reference.md](reference.md).

```sh
composer require nexmail/nexmail guzzlehttp/guzzle
```

```php
use Nexmail\NexmailClient;
use Nexmail\Messages\Requests\SendMessagesRequest;
use Nexmail\Types\{SendMessage, MessageTo, MessageEmail};

$nexmail = new NexmailClient(); // reads NEXMAIL_API_KEY

$nexmail->messages->send('your-brand-id', new SendMessagesRequest([
    'idempotencyKey' => 'receipt-1042',
    'body' => new SendMessage([
        'to' => new MessageTo(['email' => 'ana@example.com']),
        'email' => new MessageEmail(['subject' => 'Your receipt', 'html' => '<p>Thank you!</p>']),
    ]),
]));
```

## Webhooks

A delivery is refused when it is more than five minutes old. The same one can arrive twice, so skip an `id` you have seen.

```php
// Throws NexmailException if nexmail did not send it.
$event = Nexmail\Webhook::verify(
    file_get_contents('php://input'),
    $_SERVER['HTTP_NEXMAIL_SIGNATURE'] ?? null,
    getenv('NEXMAIL_WEBHOOK_SECRET'),
);
```

## Retries

Reads are retried twice on a timeout, 408, 429 or 5xx. **POSTs are never retried for you**, so a
message cannot go out twice. To repeat one safely, send the same idempotency key again.

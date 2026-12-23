<?php
require getcwd() . '/vendor/autoload.php';
use Nexmail\NexmailClient; use Nexmail\Messages\Requests\SendMessagesRequest; use Nexmail\Brands\Requests\ListBrandsRequest;
use Nexmail\Types\{SendMessage, MessageTo, MessageEmail}; use Nexmail\Exceptions\NexmailApiException;
function check($ok, $what) { if (!$ok) { fwrite(STDERR, "FAILED: $what\n"); exit(1); } }
$base = getenv('MOCK'); $nx = new NexmailClient('nxm_test', ['baseUrl' => $base, 'headers' => ['X-Run' => 'php']]);
$ids = []; foreach ($nx->brands->list(new ListBrandsRequest(['limit' => 50])) as $b) $ids[] = $b->id;
check(count($ids) === 120 && count(array_unique($ids)) === 120, 'paging ' . count($ids));
check(count(iterator_to_array($nx->brands->list(), false)) === 120, 'default paging');
$msg = new SendMessage(['to' => new MessageTo(['email' => 'a@example.com']), 'email' => new MessageEmail(['subject' => 'Hi', 'text' => 'Hello'])]);
check($nx->messages->send('ok', new SendMessagesRequest(['idempotencyKey' => 'k1', 'body' => $msg]))->data->id === 's1', 'send');
$status = function ($f) { try { $f(); } catch (NexmailApiException $e) { return $e->getCode(); } };
check($status(fn() => $nx->messages->send('down', new SendMessagesRequest(['body' => $msg]))) === 503, 'error');
check($nx->brands->get('flaky')->data->id === 'b0', 'retry'); check($status(fn() => $nx->brands->get('none')) === 404, '404');
$log = json_decode(file_get_contents("$base/_log?run=php"), true); $at = fn($p) => array_values(array_filter($log, fn($l) => str_ends_with($l['path'], $p)));
check(count($at('/down/messages')) === 1, 'POST was repeated'); check(count($at('/flaky')) === 2, 'GET not retried once');
check($at('/ok/messages')[0]['key'] === 'k1' && json_decode($at('/ok/messages')[0]['body'], true) == ['to' => ['email' => 'a@example.com'], 'email' => ['subject' => 'Hi', 'text' => 'Hello']], 'body');
check($status(fn() => $nx->users->get('ok', 'a/b ?c')) === 404, 'user');
$last = json_decode(file_get_contents("$base/_log?run=php"), true); check(str_ends_with(end($last)['path'], '/ok/users/a%2Fb%20%3Fc'), 'ID not escaped: ' . end($last)['path']);
$w = json_decode(file_get_contents("$base/_webhook"), true); $hook = fn($b, $s, $k) => \Nexmail\Webhook::verify($b, $s, $k);
check($hook($w['body'], $w['good'], 'whsec_test')['data']['to'] === 'Zoë ☕', 'webhook');
foreach ([[$w['body'] . ' ', $w['good'], 'whsec_test'], [$w['body'], $w['old'], 'whsec_test'], [$w['body'], $w['good'], 'whsec_no'], [$w['body'], null, 'whsec_test'], [$w['body'], $w['good'], '']] as $c) {
    try { $hook(...$c); check(false, 'accepted a bad webhook'); } catch (\Nexmail\Exceptions\NexmailException $e) {}
}
check($status(fn() => iterator_to_array((new NexmailClient('nxm_invalid'))->brands->list())) === 401, 'the real API');
echo "php ok\n";

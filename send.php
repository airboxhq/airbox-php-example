<?php

require __DIR__.'/vendor/autoload.php';

$client = new Airbox\Client(getenv('AIRBOX_API_KEY'));

try {
    $data = $client->messages->sendText([
        'to' => '+77011234567',
        'body' => 'Hello! Your order #1042 is ready, and you can pick it up today until 8 pm.',
        'channel' => 'whatsapp',
    ], ['idempotency_key' => 'order-1042']);
} catch (Airbox\AirboxException $error) {
    fwrite(STDERR, "{$error->errorCode}: {$error->getMessage()} ({$error->requestId})\n");
    exit(1);
}

print_r($data);

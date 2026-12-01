<?php

require __DIR__.'/vendor/autoload.php';

$client = new Airbox\Client(getenv('WHATSAPP_API_KEY'));

$data = $client->messages->send([
    'to' => '+77011234567',
    'channel' => 'whatsapp',
    'type' => 'text',
    'text' => [
        'body' => 'Hello! Your order #1042 is ready, and you can pick it up today until 8 pm.',
    ],
], ['idempotency_key' => 'order-1042']);

print_r($data);

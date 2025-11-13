<?php

return [
    'host' => env('MQTT_HOST', 'mqtt.eclipse.org'),
    'port' => env('MQTT_PORT', 1883),
    'username' => env('MQTT_USERNAME', null),
    'password' => env('MQTT_PASSWORD', null),
    'client_id' => env('MQTT_CLIENT_ID', 'notification_service_' . uniqid()),

    'topics' => [
        'notifications' => 'notifications/#',
        'message' => 'notifications/message',
        'call' => 'notifications/call',
        'media' => 'notifications/media',
        'system' => 'notifications/system',
    ],

    'qos' => 1, // Quality of Service (0, 1, 2)
];

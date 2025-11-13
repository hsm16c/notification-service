<?php

namespace App\Services\MQTT;

use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class MqttPublisher
{
    protected MqttClient $client;

    public function __construct()
    {
        $this->setupConnection();
    }

    protected function setupConnection(): void
    {
        $connectionSettings = (new ConnectionSettings)
            ->setUsername(config('mqtt.username'))
            ->setPassword(config('mqtt.password'))
            ->setKeepAliveInterval(60)
            ->setConnectTimeout(5)
            ->setUseTls(false);

        $this->client = new MqttClient(
            config('mqtt.host'),
            config('mqtt.port'),
            'notification_publisher_' . uniqid()
        );

        $this->client->connect($connectionSettings, true);
    }

    public function publish(string $topic, array $data): void
    {
        $message = json_encode($data);
        $fullTopic = config("mqtt.topics.{$topic}");

        try {
            $this->client->publish(
                $fullTopic,
                $message,
                config('mqtt.qos'),
                false // retain
            );

            Log::info('📤 Message MQTT publié', [
                'topic' => $fullTopic,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur publication MQTT', [
                'error' => $e->getMessage(),
                'topic' => $fullTopic,
            ]);
            throw $e;
        }
    }

    public function disconnect(): void
    {
        if ($this->client->isConnected()) {
            $this->client->disconnect();
        }
    }

    public function __destruct()
    {
        $this->disconnect();
    }
}

<?php

namespace App\Services\MQTT;

use App\DTOs\NotificationData;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class MqttConsumer
{
    protected MqttClient $client;

    public function __construct(
        protected NotificationService $notificationService
    ) {
        $this->setupConnection();
    }

    protected function setupConnection(): void
    {
        $connectionSettings = (new ConnectionSettings)
            ->setUsername(config('mqtt.username'))
            ->setPassword(config('mqtt.password'))
            ->setKeepAliveInterval(60)
            ->setConnectTimeout(5)
            ->setUseTls(false)
            ->setTlsSelfSignedAllowed(false);

        $this->client = new MqttClient(
            config('mqtt.host'),
            config('mqtt.port'),
            config('mqtt.client_id')
        );

        try {
            $this->client->connect($connectionSettings, true);
            Log::info('✅ Connecté au broker MQTT', [
                'host' => config('mqtt.host'),
                'port' => config('mqtt.port'),
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur connexion MQTT', [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    public function subscribe(string $topicKey = 'notifications'): void
    {
        $topic = config("mqtt.topics.{$topicKey}");
        $qos = config('mqtt.qos');

        Log::info('🎧 Abonnement au topic MQTT', [
            'topic' => $topic,
            'qos' => $qos,
        ]);

        $this->client->subscribe(
            $topic,
            function (string $topic, string $message) {
                $this->handleMessage($topic, $message);
            },
            $qos
        );

        // Boucle infinie pour écouter les messages
        Log::info('⏳ En attente de messages MQTT...');
        $this->client->loop(true);
    }

    protected function handleMessage(string $topic, string $message): void
    {
        try {
            Log::info('📩 Message MQTT reçu', [
                'topic' => $topic,
                'message' => $message,
            ]);

            // Parser le message JSON
            $data = json_decode($message, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON: ' . json_last_error_msg());
            }

            // Valider la structure
            $this->validateMessage($data);

            // Créer la notification
            $notificationData = NotificationData::fromArray($data);
            $notification = $this->notificationService->createNotification($notificationData);

            Log::info('✅ Notification créée depuis MQTT', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
                'type' => $notification->type,
                'topic' => $topic,
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erreur traitement message MQTT', [
                'error' => $e->getMessage(),
                'topic' => $topic,
                'message' => $message,
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    protected function validateMessage(array $data): void
    {
        $required = ['user_id', 'type', 'title', 'content'];

        foreach ($required as $field) {
            if (!isset($data[$field])) {
                throw new \Exception("Missing required field: {$field}");
            }
        }
    }

    public function disconnect(): void
    {
        if ($this->client->isConnected()) {
            $this->client->disconnect();
            Log::info('🔌 Déconnecté du broker MQTT');
        }
    }

    public function __destruct()
    {
        $this->disconnect();
    }
}

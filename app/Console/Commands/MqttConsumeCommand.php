<?php

namespace App\Console\Commands;

use App\Services\MQTT\MqttConsumer;
use Illuminate\Console\Command;

class MqttConsumeCommand extends Command
{
    protected $signature = 'mqtt:consume
                            {topic=notifications : Topic MQTT à écouter (notifications, message, call, media, system)}';

    protected $description = 'Consommer les messages MQTT pour créer des notifications';

    public function handle(MqttConsumer $consumer): int
    {
        $topic = $this->argument('topic');

        $this->info("🚀 Démarrage du consumer MQTT");
        $this->info("📡 Broker: " . config('mqtt.host') . ':' . config('mqtt.port'));
        $this->info("📋 Topic: " . config("mqtt.topics.{$topic}"));
        $this->line('');
        $this->warn('⚠️  Appuyez sur Ctrl+C pour arrêter');
        $this->line('');

        try {
            $consumer->subscribe($topic);
            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Erreur: {$e->getMessage()}");
            return 1;
        }
    }
}

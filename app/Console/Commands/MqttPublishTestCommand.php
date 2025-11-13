<?php

namespace App\Console\Commands;

use App\Services\MQTT\MqttPublisher;
use Illuminate\Console\Command;

class MqttPublishTestCommand extends Command
{
    protected $signature = 'mqtt:publish-test
                            {--user_id=1 : ID de l\'utilisateur}
                            {--type=message : Type de notification}
                            {--count=1 : Nombre de messages à publier}';

    protected $description = 'Publier des messages de test sur MQTT';

    public function handle(MqttPublisher $publisher): int
    {
        $userId = $this->option('user_id');
        $type = $this->option('type');
        $count = $this->option('count');

        $this->info("📤 Publication de {$count} message(s) de test");
        $this->line('');

        for ($i = 1; $i <= $count; $i++) {
            $data = [
                'user_id' => (int) $userId,
                'type' => $type,
                'channel' => 'in_app',
                'title' => "Test notification #{$i}",
                'content' => "Ceci est un message de test #{$i} publié via MQTT",
                'sender_id' => 'test_publisher',
                'meta' => [
                    'test' => true,
                    'timestamp' => now()->toIso8601String(),
                    'iteration' => $i,
                ],
            ];

            try {
                $publisher->publish($type, $data);
                $this->info("✅ Message #{$i} publié sur topic: {$type}");

                if ($i < $count) {
                    sleep(1); // Attendre 1 seconde entre chaque message
                }
            } catch (\Exception $e) {
                $this->error("❌ Erreur: {$e->getMessage()}");
                return 1;
            }
        }

        $this->line('');
        $this->info("🎉 {$count} message(s) publié(s) avec succès !");

        return 0;
    }
}

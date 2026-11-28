<?php

namespace App\Console\Commands;

use App\Models\PushNotification;
use App\Services\FcmService;
use Illuminate\Console\Command;

class SendScheduledNotifications extends Command
{
    protected $signature   = 'notifications:send-scheduled';
    protected $description = 'Envoie les notifications push programmées dont l\'heure est arrivée';

    public function handle(FcmService $fcm): int
    {
        $pending = PushNotification::pending()->get();

        if ($pending->isEmpty()) {
            return self::SUCCESS;
        }

        $this->info("Envoi de {$pending->count()} notification(s) programmée(s)...");

        foreach ($pending as $notification) {
            $this->sendOne($fcm, $notification);
        }

        return self::SUCCESS;
    }

    private function sendOne(FcmService $fcm, PushNotification $notification): void
    {
        $data = $notification->data ?? [];

        // Auto-inject navigation type for Flutter
        if (!isset($data['type']) && isset(PushNotification::$topicTypes[$notification->topic])) {
            $data['type'] = PushNotification::$topicTypes[$notification->topic];
        }

        $success = $fcm->sendToTopic($notification->topic, $notification->title, $notification->body, $data);

        $notification->update([
            'status'  => $success ? 'sent' : 'failed',
            'sent_at' => $success ? now() : null,
            'error_message' => $success ? null : 'FCM send failed',
        ]);

        $this->line(($success ? '✓' : '✗') . " [{$notification->id}] {$notification->title}");
    }
}

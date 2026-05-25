<?php

namespace App\Jobs;

use App\Models\NotificationOutbox;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessNotificationOutboxJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        NotificationOutbox::query()
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now());
            })
            ->orderBy('id')
            ->limit(50)
            ->each(function (NotificationOutbox $item): void {
                $item->increment('attempts');

                Log::info('Notification outbox stub', [
                    'id' => $item->id,
                    'channel' => $item->channel,
                    'recipient' => $item->recipient,
                ]);

                $item->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'error_message' => null,
                ]);
            });
    }
}

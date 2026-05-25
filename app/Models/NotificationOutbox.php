<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationOutbox extends Model
{
    protected $table = 'notifications_outbox';

    protected $fillable = [
        'channel', 'recipient', 'subject', 'payload', 'status',
        'attempts', 'scheduled_at', 'sent_at', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }
}

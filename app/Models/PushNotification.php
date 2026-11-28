<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PushNotification extends Model
{
    protected $fillable = [
        'title', 'body', 'topic', 'data',
        'status', 'scheduled_at', 'sent_at',
        'error_message', 'created_by',
    ];

    protected $casts = [
        'data'         => 'array',
        'scheduled_at' => 'datetime',
        'sent_at'      => 'datetime',
    ];

    // Topic labels for display
    public static array $topics = [
        'all'      => 'Tous les utilisateurs',
        'news'     => 'Actualités',
        'speeches' => 'Discours',
        'quotes'   => 'Citations',
        'videos'   => 'Vidéos',
        'gallery'  => 'Galerie photos',
        'acts'     => 'Actes présidentiels',
    ];

    // Map topic → Flutter navigation type
    public static array $topicTypes = [
        'news'     => 'news',
        'speeches' => 'speech',
        'quotes'   => 'quote',
        'videos'   => 'video',
        'gallery'  => 'photo',
        'acts'     => 'act',
    ];

    public function getTopicLabelAttribute(): string
    {
        return static::$topics[$this->topic] ?? $this->topic;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'Brouillon',
            'scheduled' => 'Programmée',
            'sent'      => 'Envoyée',
            'failed'    => 'Échec',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft'     => 'gray',
            'scheduled' => 'yellow',
            'sent'      => 'green',
            'failed'    => 'red',
            default     => 'gray',
        };
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'scheduled')
                     ->where('scheduled_at', '<=', now());
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    public const STATUSES = ['new' => 'Nuevo', 'read' => 'Leído', 'resolved' => 'Resuelto'];

    protected $fillable = ['user_id', 'name', 'email', 'phone', 'subject', 'message', 'status', 'admin_notes', 'read_at', 'resolved_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'resolved_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

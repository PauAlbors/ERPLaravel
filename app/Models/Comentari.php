<?php

namespace App\Models;

use Database\Factories\ComentariFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentari extends Model
{
    /** @use HasFactory<ComentariFactory> */
    use HasFactory;

    protected $table = 'comentaris';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'contingut',
        'data',
    ];

    protected $casts = [
        'data' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}


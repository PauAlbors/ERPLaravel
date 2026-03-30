<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistreTemps extends Model
{
    /** @use HasFactory<\Database\Factories\RegistreTempFactory> */
    use HasFactory;

    protected $table = 'registres_temps';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'data',
        'hores_treballades',
        'descripcio_treball',
    ];

    protected $casts = [
        'data' => 'date',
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


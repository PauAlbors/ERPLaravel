<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;

    protected $table = 'tickets';

    protected $fillable = [
        'projecte_id',
        'ticket_pare_id',
        'creador_id',
        'assignat_a',
        'titol',
        'descripcio',
        'codi_ticket',
        'estat',
    ];

    public static function generarCodi(int $projecteId): string
    {
        $projecte = Projecte::query()->select('codi_projecte')->find($projecteId);
        $baseCodi = $projecte?->codi_projecte ?? ('PROJ-' . now()->year . '-000');
        $count = self::where('projecte_id', $projecteId)->count();

        return $baseCodi . '-T' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }

    public function projecte(): BelongsTo
    {
        return $this->belongsTo(Projecte::class, 'projecte_id');
    }

    public function pare(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'ticket_pare_id');
    }

    public function fills(): HasMany
    {
        return $this->hasMany(Ticket::class, 'ticket_pare_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creador_id');
    }

    public function assignatA(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignat_a');
    }

    public function comentaris(): HasMany
    {
        return $this->hasMany(Comentari::class, 'ticket_id');
    }

    public function registresTemps(): HasMany
    {
        return $this->hasMany(RegistreTemps::class, 'ticket_id');
    }
}

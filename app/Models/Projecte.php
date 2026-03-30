<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Projecte extends Model
{
    use HasFactory;

    protected $table = 'projectes';
    protected $fillable = ['client_id', 'gestor_id', 'nom',
        'descripcio', 'codi_projecte', 'estat', 'data_inici', 'data_fi_prevista', 'data_fi_real',
        'pressupost_hores_estimades', 'pressupost_hores_reals'];

    protected $casts = [
        'data_inici'       => 'date',
        'data_fi_prevista' => 'date',
        'data_fi_real'     => 'date',
    ];

    public static function generarCodi(): string
    {
        $any = now()->year;
        $count = self::whereYear('created_at', $any)->count();
        return 'PROJ-' . $any . '-' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }
    // 1:N → Gestor (User)
    public function gestor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gestor_id');
    }

    public function projecte_user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'projecte_user');
    }
    // 1:N → Client
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'projecte_id');
    }

    public function configuracioProjecte(): HasOne
    {
        return $this->hasOne(ConfiguracioProjecte::class, 'projecte_id');
    }
}

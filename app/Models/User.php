<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'tarifa_hora',
        'client_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tarifa_hora' => 'decimal:2',
        ];
    }

    public function projectesGestionats(): HasMany
    {
        return $this->hasMany(Projecte::class, 'gestor_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function projectes(): BelongsToMany
    {
        return $this->belongsToMany(Projecte::class, 'projecte_user');
    }

    public function ticketsCreats(): HasMany
    {
        return $this->hasMany(Ticket::class, 'creador_id');
    }

    public function ticketsAssignats(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assignat_a');
    }

    public function comentaris(): HasMany
    {
        return $this->hasMany(Comentari::class, 'user_id');
    }

    public function registresTemps(): HasMany
    {
        return $this->hasMany(RegistreTemps::class, 'user_id');
    }
}

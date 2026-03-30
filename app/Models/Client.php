<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';
    protected $fillable = ['nom', 'cif', 'email_contacte', 'telefon', 'direccio', 'actiu'];

    public function projectes(): HasMany
    {
        return $this->hasMany(Projecte::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}

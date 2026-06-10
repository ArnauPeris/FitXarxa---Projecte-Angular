<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrenador extends Model
{
    public function sessios()
    {
        return $this->hasMany(Sessio::class);
    }

    protected $fillable = [
        'nom',
        'cognoms',
        'imatge'
    ];
}

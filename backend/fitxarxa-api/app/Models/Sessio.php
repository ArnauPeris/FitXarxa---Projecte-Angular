<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sessio extends Model
{
    protected $fillable = [
        'titol',
        'dataP',
        'places',
        'entrenador_id'
    ];

    public function entrenador()
    {
        return $this->belongsTo(Entrenador::class);
    }

    public function centres()
    {
        return $this->belongsToMany(Centre::class);
    }
}

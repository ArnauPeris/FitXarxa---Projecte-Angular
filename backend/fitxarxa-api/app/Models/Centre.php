<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Centre extends Model
{
    protected $fillable = [
        'nom',
        'adreca'
    ];

    public function sessios()
    {
        return $this->belongsToMany(Sessio::class);
    }
}

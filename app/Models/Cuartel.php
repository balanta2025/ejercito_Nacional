<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soldado;

class Cuartel extends Model
{
public function soldados() {
    return $this->hasMany(Soldado::class);
}

public function companias() {
    return $this->belongsToMany(Compania::class);
}    //
}

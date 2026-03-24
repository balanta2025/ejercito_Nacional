<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soldado;

class Compania extends Model
{
public function soldados() {
    return $this->hasMany(Soldado::class);
}

public function cuarteles() {
    return $this->belongsToMany(Cuartel::class);
}   //
}

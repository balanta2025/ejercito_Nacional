<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soldado;

class Servicio extends Model
{
public function soldados() {
    return $this->belongsToMany(Soldado::class)->withPivot('fecha');
}    //
}

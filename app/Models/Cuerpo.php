<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Soldado;

class Cuerpo extends Model

{
 public function soldados() {
    return $this->hasMany(Soldado::class);
}   //
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class soldado extends Model
{
public function cuerpo() {
    return $this->belongsTo(Cuerpo::class);
}

public function compania() {
    return $this->belongsTo(Compania::class);
}

public function cuartel() {
    return $this->belongsTo(Cuartel::class);
}

public function servicios() {
    return $this->belongsToMany(Servicio::class)->withPivot('fecha');
}   //
}

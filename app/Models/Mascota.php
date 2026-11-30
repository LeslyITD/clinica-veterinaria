<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = ['propietario_id', 'nombre', 'especie', 'raza', 'edad'];

    public function propietario() {
        return $this->belongsTo(Propietario::class);
    }
}

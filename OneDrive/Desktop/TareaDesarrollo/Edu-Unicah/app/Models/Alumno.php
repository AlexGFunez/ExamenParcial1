<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\carrera;
use App\Models\curso;


class Alumno extends Model
{
    //
    protected $fillable = [
        'nombre',
        'telefono',
        'Correo',
        'direccion',
        'Numero_Cuenta',
        'informeingreso',
    ];

    public function carrera()
    {
        return $this->belongsTo(carrera::class);
    }

    public function curso()
    {
        return $this->belongsToMany(curso::class);
    }

}

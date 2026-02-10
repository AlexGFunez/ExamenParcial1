<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class carrera extends Model
{
    //
    protected $fillable = [
        'nombre',
        'descripcion',
    ];
}

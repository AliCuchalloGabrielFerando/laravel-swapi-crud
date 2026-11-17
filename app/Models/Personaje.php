<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\Genero;

class Personaje extends Model
{
    /** @use HasFactory<\Database\Factories\PersonajeFactory> */
    use HasFactory;

    protected $fillable = [
        'nombre',
        'altura',
        'masa',
        'color_cabello',
        'color_ojos',
        'genero',
        'planeta_origen',
        'origen_swapi',
        'swapi_id'
    ];
    
    protected $casts = [
        'genero' => Genero::class,
        'origen_swapi' => 'boolean',
    ];
}

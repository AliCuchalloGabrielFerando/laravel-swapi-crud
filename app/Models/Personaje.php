<?php

namespace App\Models;

use App\Enums\Genero;
use Database\Factories\PersonajeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personaje extends Model
{
    /** @use HasFactory<PersonajeFactory> */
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
        'swapi_id',
    ];

    protected $casts = [
        'genero' => Genero::class,
        'origen_swapi' => 'boolean',
    ];
}

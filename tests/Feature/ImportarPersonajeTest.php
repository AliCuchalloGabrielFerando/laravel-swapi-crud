<?php

use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\post;

beforeEach(fn () => Http::preventStrayRequests());

test('importa un personaje desde SWAPI', function () {
    Http::fake([
        'swapi.py4e.com/api/people/1/' => Http::response([
            'name' => 'Luke Skywalker',
            'height' => '172',
            'mass' => '77',
            'hair_color' => 'blond',
            'eye_color' => 'blue',
            'gender' => 'male',
            'homeworld' => 'https://swapi.py4e.com/api/planets/1/',
        ]),
        'swapi.py4e.com/api/planets/1/' => Http::response(['name' => 'Tatooine']),
    ]);

    post('/personajes/importar', ['swapi_id' => 1])
        ->assertRedirect(route('personajes.index'));

    assertDatabaseHas('personajes', [
        'swapi_id' => 1,
        'nombre' => 'Luke Skywalker',
        'genero' => 'masculino',
        'planeta_origen' => 'Tatooine',
        'origen_swapi' => true,
    ]);
});

test('limpia los datos inconsistentes de SWAPI', function () {
    Http::fake([
        'swapi.py4e.com/api/people/16/' => Http::response([
            'name' => 'Jabba Desilijic Tiure',
            'height' => '175',
            'mass' => '1,358',
            'hair_color' => 'n/a',
            'eye_color' => 'orange',
            'gender' => 'hermaphrodite',
            'homeworld' => 'https://swapi.py4e.com/api/planets/24/',
        ]),
        'swapi.py4e.com/api/planets/24/' => Http::response(['name' => 'Nal Hutta']),
    ]);

    post('/personajes/importar', ['swapi_id' => 16])
        ->assertRedirect(route('personajes.index'));

    assertDatabaseHas('personajes', [
        'swapi_id' => 16,
        'altura' => 175,
        'masa' => null,
        'color_cabello' => null,
        'genero' => 'n/a',
    ]);
});

test('muestra un error si el personaje no existe en SWAPI', function () {
    Http::fake([
        'swapi.py4e.com/api/people/17/' => Http::response(['detail' => 'Not found'], 404),
    ]);

    post('/personajes/importar', ['swapi_id' => 17])
        ->assertSessionHasErrors('swapi_id');

    assertDatabaseCount('personajes', 0);
});

<?php

use App\Models\Personaje;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\from;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

test('crea un personaje con datos válidos', function () {
    $response = post('/personajes', [
        'nombre' => 'Luke Skywalker',
        'altura' => 172,
        'genero' => 'masculino',
    ]);

    $response->assertRedirect(route('personajes.index'));
    $response->assertSessionHas('success');
    assertDatabaseHas('personajes', ['nombre' => 'Luke Skywalker']);
});

test('no crea un personaje con datos inválidos', function () {
    $response = post('/personajes', [
        'nombre' => '',
        'altura' => -10,
        'genero' => 'desconocido',
    ]);

    $response->assertSessionHasErrors(['nombre', 'altura', 'genero']);
    assertDatabaseCount('personajes', 0);
});

test('actualiza un personaje con datos válidos', function () {
    $personaje = Personaje::factory()->create();

    $response = put("/personajes/{$personaje->id}", [
        'nombre' => 'Leia Organa',
        'altura' => 150,
        'genero' => 'femenino',
    ]);

    $response->assertRedirect(route('personajes.index'));
    $response->assertSessionHas('success');
    assertDatabaseHas('personajes', ['nombre' => 'Leia Organa']);
});

test('elimina un personaje', function () {
    $personaje = Personaje::factory()->create();

    $response = from(route('personajes.index'))->delete("/personajes/{$personaje->id}");

    $response->assertRedirect(route('personajes.index'));
    $response->assertSessionHas('success');
    assertDatabaseCount('personajes', 0);
});

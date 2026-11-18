<?php

use App\Enums\Genero;

test('mapea el género de SWAPI', function (string $swapi, Genero $esperado) {
    expect(Genero::desdeSwapi($swapi))->toBe($esperado);
})->with([
    ['male', Genero::Masculino],
    ['female', Genero::Femenino],
    ['n/a', Genero::Otro],
    ['hermaphrodite', Genero::Otro],
    ['none', Genero::Otro],
]);

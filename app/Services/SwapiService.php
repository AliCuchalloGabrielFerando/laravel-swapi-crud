<?php

namespace App\Services;

use App\Enums\Genero;
use App\Exceptions\SwapiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SwapiService
{
    const URL_BASE = 'https://swapi.py4e.com/api';

    /** @return array<string, mixed> */
    public function obtenerPersonaje(int $swapiId): array
    {
        try {
            $response = Http::timeout(10)->get(self::URL_BASE."/people/{$swapiId}/");
        } catch (ConnectionException) {
            throw new SwapiException('No se pudo conectar con SWAPI. Intenta más tarde.');
        }

        if ($response->notFound()) {
            throw new SwapiException("No existe un personaje con el ID {$swapiId} en SWAPI.");
        }

        if ($response->failed()) {
            throw new SwapiException('SWAPI respondió con un error. Intenta más tarde.');
        }

        $datos = $response->json();

        return [
            'nombre' => $datos['name'],
            'altura' => $this->aEntero($datos['height'], 300),
            'masa' => $this->aEntero($datos['mass'], 500),
            'color_cabello' => $this->limpiarTexto($datos['hair_color']),
            'color_ojos' => $this->limpiarTexto($datos['eye_color']),
            'genero' => Genero::desdeSwapi($datos['gender']),
            'planeta_origen' => $this->obtenerPlaneta($datos['homeworld']),
            'origen_swapi' => true,
            'swapi_id' => $swapiId,
        ];
    }

    private function aEntero(string $valor, int $maximo): ?int
    {
        $limpio = str_replace(',', '', $valor);

        if (! is_numeric($limpio)) {
            return null;
        }

        $numero = (int) $limpio;

        return $numero >= 1 && $numero <= $maximo ? $numero : null;
    }

    private function limpiarTexto(string $valor): ?string
    {
        return in_array($valor, ['unknown', 'n/a', 'none']) ? null : $valor;
    }

    private function obtenerPlaneta(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        try {
            $response = Http::timeout(10)->get($url);
        } catch (ConnectionException) {
            return null;
        }

        return $response->successful() ? $response->json('name') : null;
    }
}

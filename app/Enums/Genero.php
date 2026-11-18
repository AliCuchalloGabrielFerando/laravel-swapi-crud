<?php

namespace App\Enums;

enum Genero: string
{
    case Masculino = 'masculino';
    case Femenino = 'femenino';
    case Otro = 'n/a';

    public static function desdeSwapi(string $genero): Genero
    {
        return match ($genero) {
            'male' => self::Masculino,
            'female' => self::Femenino,
            default => self::Otro,
        };
    }
}

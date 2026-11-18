<?php

namespace Database\Factories;

use App\Models\Personaje;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Personaje>
 */
class PersonajeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            'altura' => $this->faker->numberBetween(1, 300),
            'masa' => $this->faker->numberBetween(1, 500),
            'color_cabello' => $this->faker->safeColorName(),
            'color_ojos' => $this->faker->safeColorName(),
            'genero' => $this->faker->randomElement(['masculino', 'femenino', 'n/a']),
            'planeta_origen' => $this->faker->city(),
            'origen_swapi' => false,
            'swapi_id' => null,
        ];
    }
}

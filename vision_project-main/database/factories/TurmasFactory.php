<?php

namespace Database\Factories;

use App\Models\Turmas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Turmas>
 */
class TurmasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->words(2, true),
            'ano_letivo' => (string) $this->faker->year(),
            'turno' => $this->faker->randomElement(['manha', 'tarde', 'noite']),
            'sala' => 'Sala '.$this->faker->numberBetween(1, 30),
        ];
    }
}

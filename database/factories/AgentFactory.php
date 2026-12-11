<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AgentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matricule' => 'AG-' . fake()->unique()->numerify('#####'),
            'nom'       => fake()->lastName(),
            'prenom'    => fake()->firstName(),
            'email'     => fake()->unique()->safeEmail(),
            'telephone' => fake()->numerify('07########'),
            'poste'     => fake()->randomElement([
                'Comptable', 'Secrétaire', 'Technicien', 'Chef de service',
                'Informaticien', 'Assistant administratif', 'Responsable RH',
            ]),
        ];
    }

}
<?php

namespace Database\Factories;

use App\Models\Equipement;
use Illuminate\Database\Eloquent\Factories\Factory;

class EquipementFactory extends Factory
{
    public function definition(): array
{
    $categories = [
        'Ordinateur' => ['Ordinateur portable', 'Ordinateur de bureau'],
        'Imprimante' => ['Imprimante laser', 'Imprimante jet d\'encre'],
        'Réseau'     => ['Routeur', 'Switch'],
        'Écran'      => ['Écran 22 pouces', 'Écran 24 pouces'],
    ];

    $categorie = fake()->randomElement(array_keys($categories));

    return [
        'code_inventaire'  => fake()->unique()->numerify('EQ-#####'),
        'designation'      => fake()->randomElement($categories[$categorie]),
        'categorie'        => $categorie,
        'marque'           => fake()->randomElement(['HP', 'Dell', 'Lenovo', 'Canon', 'Cisco']),

        'modele'           => fake()->bothify('??-###'),
        'numero_serie'     => fake()->unique()->bothify('SN-########'),
        'etat'             => fake()->randomElement(['Fonctionnel', 'En panne', 'En réparation']),
        'date_acquisition' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
        'agent_id'         => null,
    ];
}
}
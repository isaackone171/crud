<?php

namespace Database\Seeders;
use App\Models\Agent;
use App\Models\Equipement;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       $agents = Agent::factory()->count(10)->create();

Equipement::factory()
    ->count(30)
    ->state(fn () => ['agent_id' => $agents->random()->id])
    ->create();
    }
}
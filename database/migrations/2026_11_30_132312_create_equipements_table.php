<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipements', function (Blueprint $table) {

            $table->id();

            $table->string('code_inventaire')->unique();

            $table->string('designation');

            $table->string('categorie');

            $table->string('marque')->nullable();

            $table->string('modele')->nullable();

            $table->string('numero_serie')->nullable();

            $table->string('etat')->default('Fonctionnel');

            $table->date('date_acquisition')->nullable();

            $table->foreignId('agent_id')
                  ->nullable()
                  ->constrained('agents')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipements');
    }
};
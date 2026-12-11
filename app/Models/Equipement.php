<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipement extends Model
{
    use HasFactory;
    protected $fillable = [
        'code_inventaire',
        'designation',
        'categorie',
        'marque',
        'modele',
        'numero_serie',
        'etat',
        'date_acquisition',
        'agent_id',
    ];

    // Un équipement appartient à un agent
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}
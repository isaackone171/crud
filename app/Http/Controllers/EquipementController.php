<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Equipement;
use Illuminate\Http\Request;

class EquipementController extends Controller
{
    // Afficher tous les équipements
    public function index()
    {
        $equipements = Equipement::with('agent')
            ->latest()
            ->paginate(10);

        return view('equipements.index', compact('equipements'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $agents = Agent::orderBy('nom')->paginate(5);

        return view('equipements.create', compact('agents'));
    }

    // Enregistrer un équipement
    public function store(Request $request)
    {
        $data = $request->validate([
            'code_inventaire' => 'required|string|unique:equipements,code_inventaire',
            'designation' => 'required|string|max:150',
            'categorie' => 'required|string|max:100',
            'marque' => 'nullable|string|max:100',
            'modele' => 'nullable|string|max:100',
            'numero_serie' => 'nullable|string|max:100',
            'etat' => 'required|in:Fonctionnel,En panne,En réparation',
            'date_acquisition' => 'nullable|date',
            'agent_id' => 'nullable|exists:agents,id',
        ]);

        Equipement::create($data);

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement ajouté avec succès.');
    }

    // Afficher un équipement
    public function show(Equipement $equipement)
    {
        $equipement->load('agent');

        return view('equipements.show', compact('equipement'));
    }

    // Afficher le formulaire de modification
    public function edit(Equipement $equipement)
    {
        $agents = Agent::orderBy('nom')->get();

        return view('equipements.edit', compact('equipement', 'agents'));
    }

    // Modifier un équipement
    public function update(Request $request, Equipement $equipement)
    {
        $data = $request->validate([
            'code_inventaire' => 'required|string|unique:equipements,code_inventaire,' . $equipement->id,
            'designation' => 'required|string|max:150',
            'categorie' => 'required|string|max:100',
            'marque' => 'nullable|string|max:100',
            'modele' => 'nullable|string|max:100',
            'numero_serie' => 'nullable|numeric|max:100',
            'etat' => 'required|in:Fonctionnel,En panne,En réparation',
            'date_acquisition' => 'nullable|date',
            'agent_id' => 'nullable|exists:agents,id',
        ]);

        $equipement->update($data);

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement modifié avec succès.');
    }

    // Supprimer un équipement
    public function destroy(Equipement $equipement)
    {
        $equipement->delete();

        return redirect()->route('equipements.index')
            ->with('success', 'Équipement supprimé avec succès.');
    }
}
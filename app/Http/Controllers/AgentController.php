<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    // Afficher la liste des agents
    public function index()
    {
        $agents = Agent::latest()->paginate(10);

        return view('agents.index', compact('agents'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('agents.create');
    }

    // Enregistrer un nouvel agent
    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|unique:agents,matricule',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:agents,email',
            'telephone' => 'nullable|string|max:30',
            'poste' => 'nullable|string|max:100',
        ]);

        Agent::create($data);

        return redirect()->route('agents.index')
            ->with('success', 'Agent ajouté avec succès.');
    }

    // Afficher les informations d'un agent
    public function show(Agent $agent)
    {
        $agent->load('equipements');

        return view('agents.show', compact('agent'));
    }

    // Afficher le formulaire de modification
    public function edit(Agent $agent)
    {
        return view('agents.edit', compact('agent'));
    }

    // Modifier un agent
    public function update(Request $request, Agent $agent)
    {
        $data = $request->validate([
            'matricule' => 'required|string|unique:agents,matricule,' . $agent->id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:agents,email,' . $agent->id,
            'telephone' => 'required|numeric|max:30',
            'poste' => 'nullable|string|max:100',
        ]);

        $agent->update($data);

        return redirect()->route('agents.index')
            ->with('success', 'Agent modifié avec succès.');
    }

    // Supprimer un agent
    public function destroy(Agent $agent)
    {
        $agent->delete();

        return redirect()->route('agents.index')
            ->with('success', 'Agent supprimé avec succès.');
    }
}
@extends('layouts.app')

@section('title', 'Détails de l’agent')

@section('content')

<h2>Détails de l'agent</h2>

<div class="card mt-3">

    <div class="card-body">

        <p><strong>Matricule :</strong> {{ $agent->matricule }}</p>

        <p><strong>Nom :</strong> {{ $agent->nom }}</p>

        <p><strong>Prénom :</strong> {{ $agent->prenom }}</p>

        <p><strong>Email :</strong> {{ $agent->email }}</p>

        <p><strong>Téléphone :</strong> {{ $agent->telephone }}</p>

        <p><strong>Poste :</strong> {{ $agent->poste }}</p>

        <hr>

        <h4>Équipements affectés</h4>

        @forelse($agent->equipements as $equipement)

            <p>
                {{ $equipement->designation }}
                — {{ $equipement->code_inventaire }}
            </p>

        @empty

            <p class="text-muted">Aucun équipement affecté.</p>

        @endforelse

        <a href="{{ route('agents.index') }}" class="btn btn-secondary">
            Retour
        </a>

    </div>

</div>

@endsection
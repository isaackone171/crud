@extends('layouts.app')

@section('title', 'Détails de l’équipement')

@section('content')

<h2>Détails de l'équipement</h2>

<div class="card mt-3">

    <div class="card-body">

        <p><strong>Code inventaire :</strong>
            {{ $equipement->code_inventaire }}</p>

        <p><strong>Désignation :</strong>
            {{ $equipement->designation }}</p>

        <p><strong>Catégorie :</strong>
            {{ $equipement->categorie }}</p>

        <p><strong>Marque :</strong>
            {{ $equipement->marque }}</p>

        <p><strong>Modèle :</strong>
            {{ $equipement->modele }}</p>

        <p><strong>Numéro de série :</strong>
            {{ $equipement->numero_serie }}</p>

        <p><strong>État :</strong>
            {{ $equipement->etat }}</p>

        <p><strong>Date d'acquisition :</strong>
            {{ $equipement->date_acquisition }}</p>

        <p><strong>Agent responsable :</strong>

            @if($equipement->agent)

                {{ $equipement->agent->nom }}
                {{ $equipement->agent->prenom }}

            @else

                Non affecté

            @endif

        </p>

        <a href="{{ route('equipements.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

    </div>

</div>

@endsection
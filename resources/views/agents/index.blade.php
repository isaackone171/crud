@extends('layouts.app')

@section('title', 'Liste des agents')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Liste des agents</h2>

    <a href="{{ route('agents.create') }}" class="btn btn-primary">
        + Ajouter un agent
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Poste</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($agents as $agent)

                        <tr>

                            <td>{{ $agent->matricule }}</td>

                            <td>{{ $agent->nom }}</td>

                            <td>{{ $agent->prenom }}</td>

                            <td>{{ $agent->email }}</td>

                            <td>{{ $agent->telephone }}</td>

                            <td>{{ $agent->poste }}</td>

                            <td>

                                <a href="{{ route('agents.show', $agent) }}"
                                   class="btn btn-info btn-sm">
                                    Voir
                                </a>

                                <a href="{{ route('agents.edit', $agent) }}"
                                   class="btn btn-warning btn-sm">
                                    Modifier
                                </a>

                                <form action="{{ route('agents.destroy', $agent) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Voulez-vous vraiment supprimer cet agent ?')">
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Aucun agent enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $agents->links() }}

    </div>

</div>

@endsection
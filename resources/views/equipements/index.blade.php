@extends('layouts.app')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Liste des équipements</h2>

    <a href="{{ route('equipements.create') }}"
       class="btn btn-primary">
        + Ajouter un équipement
    </a>

</div>

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>Code</th>
                        <th>Désignation</th>
                        <th>Catégorie</th>
                        <th>Marque</th>
                        <th>État</th>
                        <th>Agent responsable</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($equipements as $equipement)

                        <tr>

                            <td>{{ $equipement->code_inventaire }}</td>

                            <td>{{ $equipement->designation }}</td>

                            <td>{{ $equipement->categorie }}</td>

                            <td>{{ $equipement->marque }}</td>

                            <td>{{ $equipement->etat }}</td>

                            <td>
                                @if($equipement->agent)
                                    {{ $equipement->agent->nom }}
                                    {{ $equipement->agent->prenom }}
                                @else
                                    Non affecté
                                @endif
                            </td>

                            <td>

                                <a href="{{ route('equipements.show', $equipement) }}"
                                   class="btn btn-info btn-sm">
                                    Voir
                                </a>

                                <a href="{{ route('equipements.edit', $equipement) }}"
                                   class="btn btn-warning btn-sm">
                                    Modifier
                                </a>

                                <form action="{{ route('equipements.destroy', $equipement) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Supprimer cet équipement ?')">
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Aucun équipement enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $equipements->links() }}

    </div>

</div>

@endsection
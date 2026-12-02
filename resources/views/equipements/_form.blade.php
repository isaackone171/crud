<div class="mb-3">
    <label class="form-label">Code inventaire</label>

    <input type="text"
           name="code_inventaire"
           class="form-control"
           value="{{ old('code_inventaire', $equipement->code_inventaire ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Désignation</label>

    <input type="text"
           name="designation"
           class="form-control"
           value="{{ old('designation', $equipement->designation ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Catégorie</label>

    <select name="categorie" class="form-select" required>

        <option value="">Choisir une catégorie</option>

        @foreach(['Ordinateur', 'Imprimante', 'Serveur', 'Scanner', 'Onduleur', 'Autre'] as $categorie)

            <option value="{{ $categorie }}"
                @selected(old('categorie', $equipement->categorie ?? '') == $categorie)>
                {{ $categorie }}
            </option>

        @endforeach

    </select>
</div>

<div class="mb-3">
    <label class="form-label">Marque</label>

    <input type="text"
           name="marque"
           class="form-control"
           value="{{ old('marque', $equipement->marque ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Modèle</label>

    <input type="text"
           name="modele"
           class="form-control"
           value="{{ old('modele', $equipement->modele ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Numéro de série</label>

    <input type="text"
           name="numero_serie"
           class="form-control"
           value="{{ old('numero_serie', $equipement->numero_serie ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">État</label>

    <select name="etat" class="form-select" required>

        @foreach(['Fonctionnel', 'En panne', 'En réparation'] as $etat)

            <option value="{{ $etat }}"
                @selected(old('etat', $equipement->etat ?? 'Fonctionnel') == $etat)>
                {{ $etat }}
            </option>

        @endforeach

    </select>
</div>

<div class="mb-3">
    <label class="form-label">Date d'acquisition</label>

    <input type="date"
           name="date_acquisition"
           class="form-control"
           value="{{ old('date_acquisition', isset($equipement) && $equipement->date_acquisition ? \Illuminate\Support\Carbon::parse($equipement->date_acquisition)->format('Y-m-d') : '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Agent responsable</label>

    <select name="agent_id" class="form-select">

        <option value="">Aucun agent affecté</option>

        @foreach($agents as $agent)

            <option value="{{ $agent->id }}"
                @selected((string) old('agent_id', $equipement->agent_id ?? '') === (string) $agent->id)>

                {{ $agent->nom }} {{ $agent->prenom }} ({{ $agent->matricule }})

            </option>

        @endforeach

    </select>
</div>

<button type="submit" class="btn btn-primary">
    Enregistrer
</button>

<a href="{{ route('equipements.index') }}" class="btn btn-secondary">
    Annuler
</a>
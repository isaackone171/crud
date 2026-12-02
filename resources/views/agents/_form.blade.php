<div class="mb-3">
    <label class="form-label">Matricule</label>

    <input type="text"
           name="matricule"
           class="form-control"
           value="{{ old('matricule', $agent->matricule ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Nom</label>

    <input type="text"
           name="nom"
           class="form-control"
           value="{{ old('nom', $agent->nom ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Prénom</label>

    <input type="text"
           name="prenom"
           class="form-control"
           value="{{ old('prenom', $agent->prenom ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>

    <input type="email"
           name="email"
           class="form-control"
           value="{{ old('email', $agent->email ?? '') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Téléphone</label>

    <input type="text"
           name="telephone"
           class="form-control"
           value="{{ old('telephone', $agent->telephone ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Poste</label>

    <input type="text"
           name="poste"
           class="form-control"
           value="{{ old('poste', $agent->poste ?? '') }}">
</div>

<button type="submit" class="btn btn-primary">
    Enregistrer
</button>

<a href="{{ route('agents.index') }}" class="btn btn-secondary">
    Annuler
</a>
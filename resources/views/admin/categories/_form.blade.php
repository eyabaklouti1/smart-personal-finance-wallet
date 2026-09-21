<div>

    <label for="nom">
        Nom de la catégorie
    </label>

    <input
        type="text"
        name="nom"
        id="nom"
        maxlength="100"
        value="{{ old(
            'nom',
            $categorie->nom ?? ''
        ) }}"
        required
    >

    @error('nom')
        <p>
            {{ $message }}
        </p>
    @enderror

</div>
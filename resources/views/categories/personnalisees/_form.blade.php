<?php
    $categorie =
        $categorie ?? null;
?>


<form
    method="POST"
    action="{{ $action }}"
    class="space-y-6"
>

    @csrf


    @if ($method !== 'POST')
        @method($method)
    @endif


    <div>

        <label
            for="nom"
            class="app-label"
        >
            Nom de la catégorie
        </label>

        <input
            id="nom"
            name="nom"
            type="text"
            value="{{ old(
                'nom',
                $categorie?->nom
            ) }}"
            placeholder="Ex. Club robotique"
            required
            class="app-input"
        >

        @error('nom')

            <p class="app-error">
                {{ $message }}
            </p>

        @enderror

    </div>


    <p
        class="
            rounded-2xl
            bg-primary-soft/70
            px-4
            py-3
            text-sm
            text-primary
        "
    >
        Cette catégorie sera personnelle :
        elle sera visible uniquement sur ton compte.
    </p>


    <div
        class="
            flex
            gap-3
            border-t
            border-line/60
            pt-5
        "
    >

        <button
            type="submit"
            class="btn-primary"
        >
            {{ $submitLabel }}
        </button>


        <a
            href="{{ route(
                'categories-personnalisees.index'
            ) }}"
            class="btn-glass"
        >
            Annuler
        </a>

    </div>

</form>
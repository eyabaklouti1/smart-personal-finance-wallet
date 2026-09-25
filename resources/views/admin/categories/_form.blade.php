@php
    $categorie =
        $categorie ?? null;
@endphp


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
            Nom de la catégorie globale
        </label>

        <input
            id="nom"
            name="nom"
            type="text"
            value="{{ old(
                'nom',
                $categorie?->nom
            ) }}"
            placeholder="Ex. Transport"
            required
            class="app-input"
        >

        @error('nom')

            <p class="app-error">
                {{ $message }}
            </p>

        @enderror

    </div>


    <div
        class="
            rounded-2xl
            bg-saffron-soft/70
            px-4
            py-3
            text-sm
            text-saffron
        "
    >
        Une catégorie globale sera disponible
        pour tous les utilisateurs de la plateforme.
    </div>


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
            href="{{ route('admin.categories-globales.index') }}"
            class="btn-glass"
        >
            Annuler
        </a>

    </div>

</form>
@php
    $objectif = $objectif ?? null;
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


    {{-- =====================================================
         NOM
    ====================================================== --}}
    <div>

        <label
            for="nom"
            class="app-label"
        >
            Nom de l'objectif
            <span class="text-danger">*</span>
        </label>

        <input
            id="nom"
            name="nom"
            type="text"
            maxlength="120"
            value="{{ old(
                'nom',
                $objectif?->nom
            ) }}"
            placeholder="Ex. PC Gaming"
            required
            class="app-input"
        >

        @error('nom')
            <p class="app-error">
                {{ $message }}
            </p>
        @enderror

    </div>


    {{-- =====================================================
         MONTANT CIBLE + DATE LIMITE
    ====================================================== --}}
    <div class="grid gap-5 sm:grid-cols-2">

        {{-- Montant cible --}}
        <div>

            <label
                for="montant_cible"
                class="app-label"
            >
                Montant cible (DT)
                <span class="text-danger">*</span>
            </label>

            <input
                id="montant_cible"
                name="montant_cible"
                type="number"
                min="0.001"
                step="0.001"
                value="{{ old(
                    'montant_cible',
                    $objectif?->montant_cible
                ) }}"
                placeholder="0.000"
                required
                class="app-input"
            >

            @error('montant_cible')
                <p class="app-error">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Date limite --}}
        <div>

            <label
                for="date_limite"
                class="app-label"
            >
                Date limite
                <span class="text-danger">*</span>
            </label>

            <input
                id="date_limite"
                name="date_limite"
                type="date"
                value="{{ old(
                    'date_limite',
                    $objectif?->date_limite?->format('Y-m-d')
                ) }}"
                required
                class="app-input"
            >

            @error('date_limite')
                <p class="app-error">
                    {{ $message }}
                </p>
            @enderror

        </div>

    </div>


    {{-- =====================================================
         MONTANT ACTUEL
         uniquement informatif en modification
    ====================================================== --}}
    @if ($objectif)

        <div
            class="
                flex
                flex-col
                gap-2
                rounded-2xl
                border
                border-line
                bg-paper/60
                px-4
                py-3
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            <span class="text-sm text-muted">
                Montant actuellement épargné
            </span>

            <span
                class="
                    text-sm
                    font-semibold
                    text-primary
                "
            >
                {{ number_format(
                    (float) $objectif->montant_actuel,
                    3,
                    ',',
                    ' '
                ) }}
                DT
            </span>

        </div>

        <p class="text-xs text-muted">
            Le montant actuel ne peut pas être modifié directement.
            Utilisez les actions Épargner ou Retirer.
        </p>

    @endif


    {{-- =====================================================
         ACTIONS
    ====================================================== --}}
    <div class="flex flex-wrap gap-3">

        <button
            type="submit"
            class="btn-primary"
        >
            {{ $submitLabel }}
        </button>

        <a
            href="{{ route(
                'objectifs-epargne.index'
            ) }}"
            class="btn-glass"
        >
            Annuler
        </a>

    </div>

</form>
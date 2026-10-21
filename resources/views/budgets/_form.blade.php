@php
    $budget = $budget ?? null;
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
         CATÉGORIE
    ====================================================== --}}
    <div>

        <label
            for="categorie_id"
            class="app-label"
        >
            Catégorie
            <span class="text-danger">*</span>
        </label>

        <select
            id="categorie_id"
            name="categorie_id"
            required
            class="app-input"
        >
            <option value="">
                Choisir une catégorie
            </option>


            {{-- Catégories globales --}}
            @if ($globalCategories->isNotEmpty())

                <optgroup label="Catégories globales">

                    @foreach ($globalCategories as $categorie)

                        <option
                            value="{{ $categorie->id }}"
                            @selected(
                                (string) old(
                                    'categorie_id',
                                    $budget?->categorie_id
                                )
                                ===
                                (string) $categorie->id
                            )
                        >
                            {{ $categorie->nom }}
                        </option>

                    @endforeach

                </optgroup>

            @endif


            {{-- Catégories personnalisées --}}
            @if ($personalCategories->isNotEmpty())

                <optgroup label="Mes catégories">

                    @foreach ($personalCategories as $categorie)

                        <option
                            value="{{ $categorie->id }}"
                            @selected(
                                (string) old(
                                    'categorie_id',
                                    $budget?->categorie_id
                                )
                                ===
                                (string) $categorie->id
                            )
                        >
                            {{ $categorie->nom }}
                        </option>

                    @endforeach

                </optgroup>

            @endif

        </select>


        @error('categorie_id')

            <p class="app-error">
                {{ $message }}
            </p>

        @enderror

    </div>


    {{-- =====================================================
         MOIS + MONTANT
    ====================================================== --}}
    <div class="grid gap-5 sm:grid-cols-2">


        {{-- Mois --}}
        <div>

            <label
                for="mois"
                class="app-label"
            >
                Mois
                <span class="text-danger">*</span>
            </label>

            <input
                id="mois"
                name="mois"
                type="month"
                value="{{ old(
                    'mois',
                    $budget?->mois
                ) }}"
                required
                class="app-input"
            >


            @error('mois')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Montant limite --}}
        <div>

            <label
                for="montant_limite"
                class="app-label"
            >
                Montant limite (DT)
                <span class="text-danger">*</span>
            </label>

            <input
                id="montant_limite"
                name="montant_limite"
                type="number"
                min="0.001"
                step="0.001"
                value="{{ old(
                    'montant_limite',
                    $budget?->montant_limite
                ) }}"
                placeholder="0.000"
                required
                class="app-input"
            >


            @error('montant_limite')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>

    </div>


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
            href="{{ route('budgets.index') }}"
            class="btn-glass"
        >
            Annuler
        </a>

    </div>

</form>
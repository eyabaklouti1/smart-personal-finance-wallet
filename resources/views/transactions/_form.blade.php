<?php

    $transaction =
        $transaction ?? null;

    $isEdit =
        $transaction !== null;


    $transactionType =
        $transaction?->type
        instanceof \BackedEnum
            ? $transaction->type->value
            : $transaction?->type;


    $transactionDate =
        $transaction?->date
        instanceof \Carbon\CarbonInterface
            ? $transaction->date->format('Y-m-d')
            : $transaction?->date;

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



    {{-- Description --}}
    <div>

        <label
            for="description"
            class="app-label"
        >
            Description
        </label>

        <input
            id="description"
            name="description"
            type="text"
            value="{{ old(
                'description',
                $transaction?->description
            ) }}"
            placeholder="Ex. Pharmacie, salaire..."
            required
            class="app-input"
        >

        @error('description')

            <p class="app-error">
                {{ $message }}
            </p>

        @enderror

    </div>



    <div
        class="
            grid
            gap-5
            sm:grid-cols-2
        "
    >


        {{-- Montant --}}
        <div>

            <label
                for="montant"
                class="app-label"
            >
                Montant (DT)
            </label>

            <input
                id="montant"
                name="montant"
                type="number"
                min="0.001"
                step="0.001"
                value="{{ old(
                    'montant',
                    $transaction?->montant
                ) }}"
                placeholder="0.000"
                required
                class="app-input"
            >

            @error('montant')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- Date --}}
        <div>

            <label
                for="date"
                class="app-label"
            >
                Date
            </label>

            <input
                id="date"
                name="date"
                type="date"
                value="{{ old(
                    'date',
                    $transactionDate
                    ?? now()->format('Y-m-d')
                ) }}"
                max="{{ now()->toDateString() }}"
                required
                class="app-input"
            >

            @error('date')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- Type --}}
        <div>

            <label
                for="type"
                class="app-label"
            >
                Type
            </label>

            <select
                id="type"
                name="type"
                required
                class="app-input"
            >

                <option
                    value="{{ \App\Enums\TypeTransaction::DEPENSE->value }}"
                    @selected(
                        old(
                            'type',
                            $transactionType
                            ?? \App\Enums\TypeTransaction::DEPENSE->value
                        )
                        ===
                        \App\Enums\TypeTransaction::DEPENSE->value
                    )
                >
                    Dépense
                </option>

                <option
                    value="{{ \App\Enums\TypeTransaction::REVENU->value }}"
                    @selected(
                        old(
                            'type',
                            $transactionType
                        )
                        ===
                        \App\Enums\TypeTransaction::REVENU->value
                    )
                >
                    Revenu
                </option>

            </select>

            @error('type')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- ========================================================= --}}
{{-- CATÉGORIE --}}
{{-- ========================================================= --}}

<div
    x-data="quickCategory"
    @keydown.escape.window="closeModal()"
>

    {{-- Label + création rapide --}}
    <div
        class="
            flex
            items-center
            justify-between
            gap-3
        "
    >

        <label
            for="categorie_id"
            class="app-label"
        >
            Catégorie
        </label>


        <button
            type="button"
            @click="openModal()"
            class="
                text-sm
                font-medium
                text-primary
                transition
                hover:underline
            "
        >
            + Nouvelle catégorie
        </button>

    </div>



    {{-- Dropdown --}}
    <select
        id="categorie_id"
        name="categorie_id"
        required
        class="app-input"
    >

        <option value="">
            Choisir une catégorie
        </option>



        {{-- ================================================= --}}
        {{-- CATÉGORIES GLOBALES --}}
        {{-- ================================================= --}}

        @if ($globalCategories->isNotEmpty())

            <optgroup label="Catégories globales">

                @foreach (
                    $globalCategories
                    as $categorie
                )

                    <option
                        value="{{ $categorie->id }}"
                        @selected(
                            (string) old(
                                'categorie_id',
                                $transaction?->categorie_id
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



        {{-- ================================================= --}}
        {{-- CATÉGORIES PERSONNALISÉES --}}
        {{-- ================================================= --}}

        @if ($personalCategories->isNotEmpty())

            <optgroup
                id="personal-categories-group"
                label="Mes catégories"
            >

                @foreach (
                    $personalCategories
                    as $categorie
                )

                    <option
                        value="{{ $categorie->id }}"
                        @selected(
                            (string) old(
                                'categorie_id',
                                $transaction?->categorie_id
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



    {{-- ===================================================== --}}
    {{-- POPUP --}}
    {{-- ===================================================== --}}

    <div
        x-cloak
        x-show="open"
        x-transition.opacity

        @click.self="closeModal()"

        class="
            fixed
            inset-0
            z-[100]
            flex
            items-center
            justify-center
            bg-ink/40
            p-4
            backdrop-blur-sm
        "
    >

        <div
            x-show="open"
            x-transition

            class="
                w-full
                max-w-md
                rounded-[24px]
                border
                border-white/70
                bg-white/90
                p-6
                shadow-2xl
                backdrop-blur-2xl
            "
        >


            {{-- HEADER --}}
            <div
                class="
                    flex
                    items-start
                    justify-between
                    gap-4
                "
            >

                <div>

                    <h3
                        class="
                            text-lg
                            font-semibold
                            text-ink
                        "
                    >
                        Nouvelle catégorie
                    </h3>


                    <p
                        class="
                            mt-1
                            text-sm
                            text-muted
                        "
                    >
                        Elle sera ajoutée à tes
                        catégories personnelles.
                    </p>

                </div>


                <button
                    type="button"
                    @click="closeModal()"

                    class="
                        flex
                        h-9
                        w-9
                        items-center
                        justify-center
                        rounded-full
                        text-xl
                        text-muted
                        transition
                        hover:bg-black/5
                        hover:text-ink
                    "
                >
                    ×
                </button>

            </div>



            {{-- CHAMP NOM --}}
            <div class="mt-6">

                <label
                    for="quick_category_name"
                    class="app-label"
                >
                    Nom de la catégorie
                </label>


                <input
                    id="quick_category_name"
                    type="text"

                    x-model="name"

                    @keydown.enter.prevent="
                        create(
                            '{{ route('categories-personnalisees.quick-store') }}',
                            '{{ csrf_token() }}'
                        )
                    "

                    placeholder="Ex. Club robotique"

                    maxlength="100"

                    class="app-input"
                >

            </div>



            {{-- ERREUR --}}
            <template x-if="error">

                <div
                    class="
                        mt-4
                        rounded-xl
                        bg-danger-soft
                        px-4
                        py-3
                        text-sm
                        text-danger
                    "
                    x-text="error"
                ></div>

            </template>



            {{-- SUCCÈS --}}
            <template x-if="success">

                <div
                    class="
                        mt-4
                        rounded-xl
                        bg-primary-soft
                        px-4
                        py-3
                        text-sm
                        text-primary
                    "
                    x-text="success"
                ></div>

            </template>



            {{-- ACTIONS --}}
            <div
                class="
                    mt-6
                    flex
                    justify-end
                    gap-3
                "
            >

                <button
                    type="button"
                    @click="closeModal()"
                    class="btn-glass"
                    :disabled="loading"
                >
                    Annuler
                </button>


                <button
                    type="button"

                    @click="
                        create(
                            '{{ route('categories-personnalisees.quick-store') }}',
                            '{{ csrf_token() }}'
                        )
                    "

                    class="btn-primary"

                    :disabled="loading"
                >

                    <span
                        x-show="!loading"
                    >
                        Ajouter
                    </span>


                    <span
                        x-show="loading"
                    >
                        Ajout...
                    </span>

                </button>

            </div>

        </div>

    </div>

</div>

    </div>



    <div
        class="
            flex
            flex-wrap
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
            href="{{ route('transactions.index') }}"
            class="btn-glass"
        >
            Annuler
        </a>

    </div>

</form>
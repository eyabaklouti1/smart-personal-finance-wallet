<x-app-layout>

    <x-slot name="header">

        <div
            class="
                flex
                flex-col
                gap-4
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            <div>

                <h1
                    class="
                        text-xl
                        font-semibold
                        text-ink
                    "
                >
                    Transactions
                </h1>

                <p
                    class="
                        mt-1
                        text-sm
                        text-muted
                    "
                >
                    {{ $transactionsCount }}
                    opération{{ $transactionsCount > 1 ? 's' : '' }}

                    · Bilan filtré

                    <span
                        @class([
                        'font-medium',
                        'text-primary' => $balanceIsPositive,
                        'text-danger' => !$balanceIsPositive,
                    ])
                    >
                        {{ $balanceIsPositive ? '+' : '' }}
                        {{ number_format(
                            $balance,
                            3,
                            ',',
                            ' '
                        ) }}

                        DT
                    </span>
                </p>

            </div>


            <a
                href="{{ route('transactions.create') }}"
                class="btn-primary"
            >
                + Ajouter une transaction
            </a>

        </div>

    </x-slot>



    <div class="space-y-6">

        <x-flash-messages />


        {{-- ===================================================== --}}
        {{-- FILTRES --}}
        {{-- ===================================================== --}}

        <section
            class="
                app-card
                p-5
            "
        >

            <form
                method="GET"
                action="{{ route('transactions.index') }}"
                class="
                    grid
                    gap-4
                    md:grid-cols-2
                    xl:grid-cols-5
                "
            >


                {{-- Recherche --}}
                <div>

                    <label
                        for="q"
                        class="app-label"
                    >
                        Rechercher
                    </label>

                    <input
                        id="q"
                        name="q"
                        type="text"
                        value="{{ request('q') }}"
                        placeholder="Description, montant..."
                        class="app-input"
                    >

                </div>



                {{-- Période --}}
                <div>

                    <label
                        for="periode"
                        class="app-label"
                    >
                        Période
                    </label>

                    <select
                        id="periode"
                        name="periode"
                        class="app-input"
                    >

                        <option
                            value="tout"
                            @selected(
                                request('periode', 'tout')
                                === 'tout'
                            )
                        >
                            Toutes les périodes
                        </option>

                        <option
                            value="mois"
                            @selected(
                                request('periode')
                                === 'mois'
                            )
                        >
                            Ce mois
                        </option>

                        <option
                            value="3_mois"
                            @selected(
                                request('periode')
                                === '3_mois'
                            )
                        >
                            3 derniers mois
                        </option>

                        <option
                            value="annee"
                            @selected(
                                request('periode')
                                === 'annee'
                            )
                        >
                            Cette année
                        </option>

                    </select>

                </div>



                {{-- Catégorie --}}
                <div>

                    <label
                        for="categorie_id"
                        class="app-label"
                    >
                        Catégorie
                    </label>

                    <select
                        id="categorie_id"
                        name="categorie_id"
                        class="app-input"
                    >

                        <option value="">
                            Toutes
                        </option>


                        @if ($globalCategories->isNotEmpty())

                            <optgroup label="Globales">

                                @foreach (
                                    $globalCategories
                                    as $categorie
                                )

                                    <option
                                        value="{{ $categorie->id }}"
                                        @selected(
                                            (string) request(
                                                'categorie_id'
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


                        @if ($personalCategories->isNotEmpty())

                            <optgroup label="Personnelles">

                                @foreach (
                                    $personalCategories
                                    as $categorie
                                )

                                    <option
                                        value="{{ $categorie->id }}"
                                        @selected(
                                            (string) request(
                                                'categorie_id'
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
                        class="app-input"
                    >

                        <option value="">
                            Tous
                        </option>

                        <option
                            value="{{ \App\Enums\TypeTransaction::DEPENSE->value }}"
                            @selected(
                                request('type')
                                ===
                                \App\Enums\TypeTransaction::DEPENSE->value
                            )
                        >
                            Dépense
                        </option>

                        <option
                            value="{{ \App\Enums\TypeTransaction::REVENU->value }}"
                            @selected(
                                request('type')
                                ===
                                \App\Enums\TypeTransaction::REVENU->value
                            )
                        >
                            Revenu
                        </option>

                    </select>

                </div>



                {{-- Actions --}}
                <div
                    class="
                        flex
                        items-end
                        gap-2
                    "
                >

                    <button
                        type="submit"
                        class="
                            btn-primary
                            flex-1
                        "
                    >
                        Filtrer
                    </button>


                    <a
                        href="{{ route('transactions.index') }}"
                        class="btn-glass"
                    >
                        Réinitialiser
                    </a>

                </div>

            </form>

        </section>



        {{-- ===================================================== --}}
        {{-- TABLEAU --}}
        {{-- ===================================================== --}}

        <section
            class="
                app-card
                overflow-hidden
            "
        >

            @if ($transactions->isEmpty())

                <div
                    class="
                        p-12
                        text-center
                    "
                >

                    <p
                        class="
                            text-lg
                            font-semibold
                            text-ink
                        "
                    >
                        Aucune transaction trouvée
                    </p>

                    <p
                        class="
                            mt-2
                            text-sm
                            text-muted
                        "
                    >
                        Modifie les filtres ou ajoute
                        une nouvelle transaction.
                    </p>

                    <a
                        href="{{ route('transactions.create') }}"
                        class="
                            btn-primary
                            mt-6
                        "
                    >
                        Ajouter une transaction
                    </a>

                </div>

            @else

                <div class="overflow-x-auto">

                    <table
                        class="
                            min-w-full
                            text-sm
                        "
                    >

                        <thead
                            class="
                                border-b
                                border-line/70
                                bg-white/40
                                text-left
                                text-muted
                            "
                        >

                            <tr>

                                <th class="px-6 py-4 font-medium">
                                    Date
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Description
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Catégorie
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Type
                                </th>

                                <th
                                    class="
                                        px-6
                                        py-4
                                        text-right
                                        font-medium
                                    "
                                >
                                    Montant
                                </th>

                                <th
                                    class="
                                        px-6
                                        py-4
                                        text-right
                                        font-medium
                                    "
                                >
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach ($transactions as $transaction)

                                @php

                                    $type =
                                        $transaction->type instanceof \BackedEnum
                                            ? $transaction->type->value
                                            : $transaction->type;

                                    $isRevenu =
                                        $type === \App\Enums\TypeTransaction::REVENU->value;

                                    // Vérifier si la transaction est automatique
                                    $origine =
                                        $transaction->origine instanceof \BackedEnum
                                            ? $transaction->origine->value
                                            : $transaction->origine;

                                    $isAutomatic =
                                        $origine === \App\Enums\OrigineTransaction::OBJECTIF_EPARGNE->value;

                                @endphp


                                <tr
                                    class="
                                        border-b
                                        border-line/50
                                        transition
                                        last:border-0
                                        hover:bg-white/35
                                    "
                                >

                                    <td
                                        class="
                                            whitespace-nowrap
                                            px-6
                                            py-4
                                            text-muted
                                        "
                                    >
                                        {{
                                            $transaction->date
                                            instanceof \Carbon\CarbonInterface
                                                ? $transaction->date
                                                    ->format('d/m/Y')
                                                : $transaction->date
                                        }}
                                    </td>


                                    <td
                                        class="
                                            px-6
                                            py-4
                                            font-medium
                                            text-ink
                                        "
                                    >
                                        {{
                                            $transaction->description
                                            ?: 'Sans description'
                                        }}
                                    </td>


                                    <td class="px-6 py-4">

                                        <span
                                            class="
                                                inline-flex
                                                rounded-full
                                                bg-primary-soft
                                                px-3
                                                py-1
                                                text-xs
                                                font-medium
                                                text-primary
                                            "
                                        >
                                            {{
                                                $transaction
                                                    ->categorie
                                                    ?->nom
                                                ?? 'Sans catégorie'
                                            }}
                                        </span>

                                    </td>


                                    <td class="px-6 py-4">

                                        @if ($isRevenu)

                                            <span
                                                class="
                                                    text-sm
                                                    font-medium
                                                    text-primary
                                                "
                                            >
                                                Revenu
                                            </span>

                                        @else

                                            <span
                                                class="
                                                    text-sm
                                                    font-medium
                                                    text-danger
                                                "
                                            >
                                                Dépense
                                            </span>

                                        @endif

                                    </td>


                                    <td
                                        @class([
                                            'whitespace-nowrap px-6 py-4 text-right font-semibold tabular-nums',
                                            'text-primary' => $isRevenu,
                                            'text-danger' => !$isRevenu,
                                        ])
                                    >

                                        {{ $isRevenu ? '+' : '-' }}

                                        {{
                                            number_format(
                                                $transaction->montant,
                                                3,
                                                ',',
                                                ' '
                                            )
                                        }}

                                        DT

                                    </td>


                                    
                                <td class="whitespace-nowrap px-6 py-4 text-right">

                                    @if (! $isAutomatic)

                                        <div class="flex items-center justify-end gap-4">

                                            {{-- Bouton Modifier --}}
                                            <a
                                                href="{{ route('transactions.edit', $transaction) }}"
                                                class="text-sm font-medium text-primary hover:underline"
                                            >
                                                Modifier
                                            </a>

                                            {{-- Bouton Supprimer --}}
                                            <form
                                                method="POST"
                                                action="{{ route('transactions.destroy', $transaction) }}"
                                                class="inline"
                                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette transaction ?');"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-sm font-medium text-danger hover:underline"
                                                >
                                                    Supprimer
                                                </button>
                                            </form>

                                        </div>

                                    @else

                                        {{-- Transaction automatique : aucune modification autorisée --}}
                                        <span
                                            class="
                                                inline-flex
                                                rounded-full
                                                bg-violet-soft
                                                px-2.5
                                                py-1
                                                text-xs
                                                font-medium
                                                text-violet
                                            "
                                        >
                                            Automatique
                                        </span>

                                    @endif

                                </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                <div
                    class="
                        border-t
                        border-line/60
                        px-6
                        py-4
                    "
                >
                    {{ $transactions->links() }}
                </div>

            @endif

        </section>

    </div>

</x-app-layout>
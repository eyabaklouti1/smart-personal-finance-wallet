<x-app-layout>

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <x-slot name="header">

        <div
            class="
                flex flex-col gap-4
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >

            <div>

                <a
                    href="{{ route('objectifs-epargne.index') }}"
                    class="
                        text-sm
                        font-medium
                        text-primary
                        hover:underline
                    "
                >
                    ← Objectifs
                </a>


                <h1
                    class="
                        mt-2
                        text-xl
                        font-semibold
                        text-ink
                    "
                >
                    {{ $objectif->nom }}
                </h1>


                <p class="mt-1 text-sm text-muted">
                    Échéance

                    {{ $objectif
                        ->date_limite
                        ->locale('fr')
                        ->translatedFormat('d F Y')
                    }}
                </p>

            </div>


            <div class="flex flex-wrap gap-3">

                <a
                    href="{{ route(
                        'objectifs-epargne.edit',
                        $objectif
                    ) }}"
                    class="btn-glass"
                >
                    Modifier
                </a>

            </div>

        </div>

    </x-slot>


    {{-- =====================================================
         CALCULS D'AFFICHAGE
    ====================================================== --}}
    @php

        $progressionReelle =
            (float) $progression;

        /*
         * La progression réelle peut dépasser 100 %.
         *
         * Pour le cercle graphique,
         * on limite seulement l'affichage à 100 %.
         */
        $progressionVisuelle =
            min(
                $progressionReelle,
                100
            );

    @endphp


    {{-- =====================================================
         CONTENU
    ====================================================== --}}
    <div
        x-data="{
            action: @js(old('operation'))
        }"
        class="space-y-6"
    >

        <x-flash-messages />


        {{-- =================================================
             RÉSUMÉ
        ================================================== --}}
        <div
            class="
                grid
                gap-5
                lg:grid-cols-2
            "
        >

            {{-- =============================================
                 PROGRESSION
            ============================================== --}}
            <section class="app-card p-6">

                <div
                    class="
                        flex
                        flex-col
                        gap-6
                        sm:flex-row
                        sm:items-center
                    "
                >

                    {{-- Cercle de progression --}}
                    <div
                        class="
                            relative
                            grid
                            h-28
                            w-28
                            shrink-0
                            place-items-center
                            rounded-full
                        "
                        style="
                            background:
                                conic-gradient(
                                    #4E6A24
                                    {{ $progressionVisuelle }}%,
                                    #DFDCD1
                                    {{ $progressionVisuelle }}%
                                );
                        "
                    >

                        <div
                            class="
                                grid
                                h-20
                                w-20
                                place-items-center
                                rounded-full
                                bg-white
                            "
                        >

                            <span
                                class="
                                    font-serif
                                    text-xl
                                    text-ink
                                "
                            >
                                {{ number_format(
                                    $progressionReelle,
                                    0,
                                    ',',
                                    ' '
                                ) }}
                                %
                            </span>

                        </div>

                    </div>


                    {{-- Montants --}}
                    <div>

                        <div
                            class="
                                flex
                                flex-wrap
                                items-baseline
                                gap-2
                            "
                        >

                            <span
                                class="
                                    font-serif
                                    text-3xl
                                    text-ink
                                "
                            >
                                {{ number_format(
                                    (float) $objectif->montant_actuel,
                                    3,
                                    ',',
                                    ' '
                                ) }}
                            </span>


                            <span class="text-muted">
                                /
                                {{ number_format(
                                    (float) $objectif->montant_cible,
                                    3,
                                    ',',
                                    ' '
                                ) }}
                                DT
                            </span>

                        </div>


                        <p
                            class="
                                mt-3
                                text-sm
                                text-muted
                            "
                        >
                            progression =
                            montant actuel ÷ montant cible
                        </p>


                        @if ($estAtteint)

                            <span
                                class="
                                    mt-4
                                    inline-flex
                                    rounded-full
                                    bg-primary-soft
                                    px-3
                                    py-1
                                    text-xs
                                    font-semibold
                                    text-primary
                                "
                            >
                                Objectif atteint
                            </span>

                        @else

                            <span
                                class="
                                    mt-4
                                    inline-flex
                                    rounded-full
                                    bg-violet-soft
                                    px-3
                                    py-1
                                    text-xs
                                    font-semibold
                                    text-violet
                                "
                            >
                                En cours
                            </span>

                        @endif

                    </div>

                </div>

            </section>


            {{-- =============================================
                 MONTANT RESTANT
            ============================================== --}}
            <section
                class="
                    rounded-[22px]
                    border
                    border-white/10
                    bg-gradient-to-br
                    from-ink
                    to-ink-soft
                    p-6
                    text-white
                    shadow-soft
                "
            >

                @if ($estAtteint)

                    <p class="text-sm text-slate-300">
                        Objectif atteint
                    </p>

                    <p
                        class="
                            mt-4
                            font-serif
                            text-4xl
                        "
                    >
                        0,000

                        <span
                            class="
                                font-sans
                                text-lg
                                text-slate-300
                            "
                        >
                            DT
                        </span>
                    </p>


                    <p class="mt-5 text-sm text-slate-300">
                        Félicitations, votre montant cible
                        a été atteint.
                    </p>

                @else

                    <p class="text-sm text-slate-300">
                        Il vous manque
                    </p>


                    <p
                        class="
                            mt-4
                            font-serif
                            text-4xl
                        "
                    >
                        {{ number_format(
                            (float) $montantRestant,
                            3,
                            ',',
                            ' '
                        ) }}

                        <span
                            class="
                                font-sans
                                text-lg
                                text-slate-300
                            "
                        >
                            DT
                        </span>
                    </p>


                    <p class="mt-5 text-sm text-slate-300">
                        Continuez à alimenter cet objectif
                        pour atteindre votre montant cible.
                    </p>

                @endif

            </section>

        </div>


        {{-- =================================================
             ACTIONS FINANCIÈRES
        ================================================== --}}
        <div
            class="
                grid
                gap-5
                lg:grid-cols-2
            "
        >

            {{-- =============================================
                 ÉPARGNER
            ============================================== --}}
            <section class="app-card p-6">

                <button
                    type="button"
                    @click="
                        action =
                            action === 'epargner'
                                ? null
                                : 'epargner'
                    "
                    class="btn-primary w-full"
                >
                    Épargner un montant
                </button>


                <p
                    class="
                        mt-4
                        text-sm
                        leading-6
                        text-muted
                    "
                >
                    Diminue le solde disponible,
                    augmente le montant épargné
                    et crée automatiquement une transaction.
                </p>


                <div
                    x-cloak
                    x-show="action === 'epargner'"
                    x-transition
                    class="
                        mt-5
                        border-t
                        border-line
                        pt-5
                    "
                >

                    <form
                        method="POST"
                        action="{{ route(
                            'objectifs-epargne.epargner',
                            $objectif->id
                        ) }}"
                        class="space-y-4"
                    >

                        @csrf


                        {{-- Permet de savoir quel formulaire
                             doit rester ouvert après une erreur --}}
                        <input
                            type="hidden"
                            name="operation"
                            value="epargner"
                        >


                        <div>

                            <label
                                for="montant-epargner"
                                class="app-label"
                            >
                                Montant à épargner
                            </label>


                            <input
                                id="montant-epargner"
                                name="montant"
                                type="number"
                                min="0.001"
                                step="0.001"
                                value="{{ old('operation') === 'epargner'
                                    ? old('montant')
                                    : ''
                                }}"
                                required
                                placeholder="0.000"
                                class="app-input"
                            >


                            @error('montant')

                                @if (
                                    old('operation') ===
                                    'epargner'
                                )

                                    <p class="app-error">
                                        {{ $message }}
                                    </p>

                                @endif

                            @enderror

                        </div>


                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            Confirmer l'épargne
                        </button>

                    </form>

                </div>

            </section>


            {{-- =============================================
                 RETIRER
            ============================================== --}}
            <section class="app-card p-6">

                <button
                    type="button"
                    @click="
                        action =
                            action === 'retirer'
                                ? null
                                : 'retirer'
                    "
                    class="
                        btn-glass
                        w-full
                    "
                    @disabled(
                        (float) $objectif->montant_actuel <= 0
                    )
                >
                    Retirer de l'épargne
                </button>


                <p
                    class="
                        mt-4
                        text-sm
                        leading-6
                        text-muted
                    "
                >
                    Le montant retiré ne peut jamais dépasser

                    <strong class="text-ink">
                        {{ number_format(
                            (float) $objectif->montant_actuel,
                            3,
                            ',',
                            ' '
                        ) }}
                        DT
                    </strong>

                    déjà épargnés.
                </p>


                @if (
                    (float) $objectif->montant_actuel <= 0
                )

                    <p
                        class="
                            mt-3
                            text-xs
                            text-muted
                        "
                    >
                        Aucun montant n'est actuellement
                        disponible pour un retrait.
                    </p>

                @endif


                <div
                    x-cloak
                    x-show="action === 'retirer'"
                    x-transition
                    class="
                        mt-5
                        border-t
                        border-line
                        pt-5
                    "
                >

                    <form
                        method="POST"
                        action="{{ route(
                            'objectifs-epargne.retirer',
                            $objectif->id
                        ) }}"
                        class="space-y-4"
                    >

                        @csrf


                        {{-- Permet de rouvrir Retirer
                             en cas d'erreur --}}
                        <input
                            type="hidden"
                            name="operation"
                            value="retirer"
                        >


                        <div>

                            <label
                                for="montant-retirer"
                                class="app-label"
                            >
                                Montant à retirer
                            </label>


                            <input
                                id="montant-retirer"
                                name="montant"
                                type="number"
                                min="0.001"
                                max="{{ $objectif->montant_actuel }}"
                                step="0.001"
                                value="{{ old('operation') === 'retirer'
                                    ? old('montant')
                                    : ''
                                }}"
                                required
                                placeholder="0.000"
                                class="app-input"
                            >


                            @error('montant')

                                @if (
                                    old('operation') ===
                                    'retirer'
                                )

                                    <p class="app-error">
                                        {{ $message }}
                                    </p>

                                @endif

                            @enderror


                            <p
                                class="
                                    mt-2
                                    text-xs
                                    text-muted
                                "
                            >
                                Maximum disponible :

                                {{ number_format(
                                    (float) $objectif->montant_actuel,
                                    3,
                                    ',',
                                    ' '
                                ) }}
                                DT
                            </p>

                        </div>


                        <button
                            type="submit"
                            class="btn-glass"
                        >
                            Confirmer le retrait
                        </button>

                    </form>

                </div>

            </section>

        </div>


        {{-- =================================================
             HISTORIQUE DES MOUVEMENTS
        ================================================== --}}
        <section class="app-card p-6">

            <h2
                class="
                    text-lg
                    font-semibold
                    text-ink
                "
            >
                Historique des mouvements
            </h2>


            @if ($objectif->transactions->isEmpty())

                <div
                    class="
                        mt-5
                        rounded-2xl
                        border
                        border-dashed
                        border-line
                        p-8
                        text-center
                    "
                >

                    <p class="text-sm text-muted">
                        Aucun mouvement pour cet objectif.
                    </p>

                </div>


            @else

                <div class="mt-5 overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr
                                class="
                                    border-b
                                    border-line
                                    text-left
                                    text-sm
                                    text-muted
                                "
                            >

                                <th class="px-3 py-3">
                                    Date
                                </th>

                                <th class="px-3 py-3">
                                    Mouvement
                                </th>

                                <th
                                    class="
                                        px-3
                                        py-3
                                        text-right
                                    "
                                >
                                    Montant
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach (
                                $objectif->transactions
                                as $transaction
                            )

                                @php

                                    $type =
                                        $transaction->type
                                        instanceof \BackedEnum
                                            ? $transaction
                                                ->type
                                                ->value
                                            : $transaction
                                                ->type;

                                    $isEpargne =
                                        $type ===
                                        \App\Enums\TypeTransaction
                                            ::DEPENSE
                                            ->value;

                                @endphp


                                <tr
                                    class="
                                        border-b
                                        border-line/70
                                        last:border-0
                                    "
                                >

                                    {{-- Date --}}
                                    <td
                                        class="
                                            whitespace-nowrap
                                            px-3
                                            py-4
                                            text-sm
                                            text-ink
                                        "
                                    >
                                        {{ $transaction
                                            ->date
                                            ->locale('fr')
                                            ->translatedFormat(
                                                'd M. Y'
                                            )
                                        }}
                                    </td>


                                    {{-- Type de mouvement --}}
                                    <td
                                        class="
                                            px-3
                                            py-4
                                            text-sm
                                            text-ink
                                        "
                                    >

                                        {{ $isEpargne
                                            ? 'Épargner'
                                            : 'Retirer'
                                        }}


                                        <span
                                            class="
                                                ml-2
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
                                            automatique
                                        </span>

                                    </td>


                                    {{-- Montant --}}
                                    <td
                                        class="
                                            whitespace-nowrap
                                            px-3
                                            py-4
                                            text-right
                                            text-sm
                                            font-semibold

                                            {{ $isEpargne
                                                ? 'text-danger'
                                                : 'text-primary'
                                            }}
                                        "
                                    >

                                        {{ $isEpargne
                                            ? '−'
                                            : '+'
                                        }}

                                        {{ number_format(
                                            (float) $transaction->montant,
                                            3,
                                            ',',
                                            ' '
                                        ) }}

                                        DT

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                <p
                    class="
                        mt-5
                        text-xs
                        leading-5
                        text-muted
                    "
                >
                    Ces mouvements sont générés automatiquement
                    par les actions d'épargne et de retrait.
                    Ils restent également consultables dans
                    l'historique général des transactions.
                </p>

            @endif

        </section>

    </div>

</x-app-layout>

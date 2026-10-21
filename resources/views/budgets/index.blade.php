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
                <h1 class="text-xl font-semibold text-ink">
                    Budgets
                </h1>

                <p class="mt-1 text-sm text-muted">
                    Suivez vos limites de dépenses par catégorie et par mois.
                </p>
            </div>

            <a
                href="{{ route('budgets.create') }}"
                class="btn-primary"
            >
                + Nouveau budget
            </a>

        </div>

    </x-slot>


    <div class="space-y-6">

        {{-- =================================================
             MESSAGES
        ================================================== --}}
        <x-flash-messages />


        {{-- =================================================
             AUCUN BUDGET
        ================================================== --}}
        @if ($budgets->isEmpty())

            <section
                class="
                    overflow-hidden
                    rounded-[24px]
                    border
                    border-white/10
                    bg-gradient-to-br
                    from-ink
                    to-ink-soft
                    p-6
                    shadow-soft
                    sm:p-8
                "
            >

                <div class="max-w-2xl">

                    <p
                        class="
                            font-serif
                            text-2xl
                            text-white
                            sm:text-3xl
                        "
                    >
                        Fixe ta première limite
                    </p>

                    <p
                        class="
                            mt-3
                            text-sm
                            leading-6
                            text-slate-300
                        "
                    >
                        Un budget associe une catégorie, un mois
                        et un montant limite.

                        Les dépenses manuelles enregistrées dans
                        cette catégorie sont ensuite comptabilisées
                        automatiquement.
                    </p>

                    <a
                        href="{{ route('budgets.create') }}"
                        class="btn-primary mt-6 inline-flex"
                    >
                        Créer mon premier budget
                    </a>

                </div>

            </section>


            <section class="app-card p-6 sm:p-8">

                <div
                    class="
                        rounded-[20px]
                        border
                        border-dashed
                        border-line
                        p-8
                        text-center
                    "
                >

                    <h2 class="font-semibold text-ink">
                        Pas encore de budget actif
                    </h2>

                    <p
                        class="
                            mx-auto
                            mt-2
                            max-w-xl
                            text-sm
                            leading-6
                            text-muted
                        "
                    >
                        Créer un budget ne retire aucun argent de
                        votre solde. Il sert uniquement à suivre
                        vos dépenses pour une catégorie et un mois.
                    </p>

                </div>

            </section>


        @else

            {{-- =================================================
                 LISTE DES BUDGETS
            ================================================== --}}
            <div
                class="
                    grid
                    gap-5
                    md:grid-cols-2
                    xl:grid-cols-3
                "
            >

                @foreach ($budgets as $item)

                    @php

                        /*
                         * Données préparées
                         * dans BudgetController@index.
                         */
                        $budget =
                            $item['budget'];

                        $indicateurs =
                            $item['indicateurs'];


                        /*
                         * Progression réelle.
                         *
                         * Exemple :
                         * 70.00
                         * 110.00
                         */
                        $progressionReelle =
                            (float) $indicateurs[
                                'progression'
                            ];


                        /*
                         * Pour la largeur CSS,
                         * on bloque à 100 %.
                         *
                         * Un budget à 120 %
                         * reste affiché avec
                         * une barre pleine.
                         */
                        $progressionBarre =
                            min(
                                $progressionReelle,
                                100
                            );


                        $niveau =
                            $indicateurs[
                                'niveau'
                            ];


                        /*
                         * Couleur de progression.
                         */
                        $progressClass =
                            match ($niveau) {

                                'depasse' =>
                                    'bg-danger',

                                'eleve' =>
                                    'bg-danger',

                                'attention' =>
                                    'bg-saffron',

                                default =>
                                    'bg-primary',
                            };


                        /*
                         * Badge de statut.
                         */
                        $statusClasses =
                            match ($niveau) {

                                'depasse' =>
                                    'bg-danger-soft text-danger',

                                'eleve' =>
                                    'bg-danger-soft text-danger',

                                'attention' =>
                                    'bg-saffron-soft text-saffron',

                                default =>
                                    'bg-primary-soft text-primary',
                            };


                        $statusLabel =
                            match ($niveau) {

                                'depasse' =>
                                    'Budget dépassé',

                                'eleve' =>
                                    'Niveau élevé',

                                'attention' =>
                                    'Attention',

                                default =>
                                    'Situation confortable',
                            };


                        /*
                         * Mois lisible :
                         *
                         * 2026-10
                         * devient
                         * octobre 2026
                         */
                        $mois =
                            \Carbon\Carbon::createFromFormat(
                                'Y-m',
                                $budget->mois
                            )
                                ->locale('fr')
                                ->translatedFormat(
                                    'F Y'
                                );

                    @endphp


                    {{-- =========================================
                         CARTE BUDGET
                    ========================================== --}}
                    <article
                        class="
                            app-card
                            flex
                            flex-col
                            p-5
                            sm:p-6
                        "
                    >

                        {{-- -------------------------------------
                             CATÉGORIE + STATUT
                        -------------------------------------- --}}
                        <div
                            class="
                                flex
                                items-start
                                justify-between
                                gap-3
                            "
                        >

                            <div>

                                <h2
                                    class="
                                        text-lg
                                        font-semibold
                                        text-ink
                                    "
                                >
                                    {{ $budget->categorie->nom }}
                                </h2>

                                <p
                                    class="
                                        mt-1
                                        text-sm
                                        capitalize
                                        text-muted
                                    "
                                >
                                    {{ $mois }}
                                </p>

                            </div>


                            <span
                                class="
                                    rounded-full
                                    px-3
                                    py-1
                                    text-xs
                                    font-semibold
                                    {{ $statusClasses }}
                                "
                            >
                                {{ $statusLabel }}
                            </span>

                        </div>


                        {{-- -------------------------------------
                             MONTANTS
                        -------------------------------------- --}}
                        <div
                            class="
                                mt-6
                                grid
                                grid-cols-2
                                gap-4
                            "
                        >

                            <div>
                                <p class="text-xs text-muted">
                                    Limite
                                </p>

                                <p
                                    class="
                                        mt-1
                                        font-semibold
                                        text-ink
                                    "
                                >
                                    {{ number_format(
                                        (float) $budget->montant_limite,
                                        3,
                                        ',',
                                        ' '
                                    ) }}
                                    DT
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-muted">
                                    Utilisé
                                </p>

                                <p
                                    class="
                                        mt-1
                                        font-semibold
                                        text-ink
                                    "
                                >
                                    {{ number_format(
                                        (float) $indicateurs[
                                            'montant_utilise'
                                        ],
                                        3,
                                        ',',
                                        ' '
                                    ) }}
                                    DT
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-muted">
                                    Restant
                                </p>

                                <p
                                    class="
                                        mt-1
                                        font-semibold
                                        {{ (float) $indicateurs[
                                            'montant_restant'
                                        ] < 0
                                            ? 'text-danger'
                                            : 'text-primary'
                                        }}
                                    "
                                >
                                    {{ number_format(
                                        (float) $indicateurs[
                                            'montant_restant'
                                        ],
                                        3,
                                        ',',
                                        ' '
                                    ) }}
                                    DT
                                </p>
                            </div>


                            <div>
                                <p class="text-xs text-muted">
                                    Progression
                                </p>

                                <p
                                    class="
                                        mt-1
                                        font-semibold
                                        text-ink
                                    "
                                >
                                    {{ number_format(
                                        $progressionReelle,
                                        2,
                                        ',',
                                        ' '
                                    ) }}
                                    %
                                </p>
                            </div>

                        </div>


                        {{-- -------------------------------------
                             BARRE DE PROGRESSION
                        -------------------------------------- --}}
                        <div class="mt-6">

                            <div
                                class="
                                    h-2
                                    overflow-hidden
                                    rounded-full
                                    bg-line/50
                                "
                            >

                                <div
                                    class="
                                        {{ $progressClass }}
                                        h-full
                                        rounded-full
                                        transition-all
                                        duration-300
                                    "
                                    style="
                                        width:
                                        {{ $progressionBarre }}%;
                                    "
                                >
                                </div>

                            </div>

                        </div>


                        {{-- -------------------------------------
                             DÉPASSEMENT
                        -------------------------------------- --}}
                        @if ($indicateurs['est_depasse'])

                            <div
                                class="
                                    mt-4
                                    rounded-xl
                                    border
                                    border-danger/30
                                    bg-danger-soft
                                    px-4
                                    py-3
                                "
                            >

                                <p
                                    class="
                                        text-sm
                                        font-medium
                                        text-danger
                                    "
                                >
                                    Dépassement :
                                    {{ number_format(
                                        (float) $indicateurs[
                                            'depassement'
                                        ],
                                        3,
                                        ',',
                                        ' '
                                    ) }}
                                    DT
                                </p>

                            </div>

                        @endif


                        {{-- -------------------------------------
                            ACTIONS
                        -------------------------------------- --}}
                        <div
                            class="
                                mt-auto
                                flex
                                items-center
                                justify-end
                                gap-3
                                pt-6
                            "
                        >

                            {{-- Modifier --}}
                            <a
                                href="{{ route(
                                    'budgets.edit',
                                    $budget
                                ) }}"
                                class="btn-glass"
                            >
                                Modifier
                            </a>


                            {{-- Supprimer --}}
                            <form
                                method="POST"
                                action="{{ route(
                                    'budgets.destroy',
                                    $budget
                                ) }}"
                                onsubmit="
                                    return confirm(
                                        'Voulez-vous vraiment supprimer ce budget ?'
                                    );
                                "
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="
                                        inline-flex
                                        items-center
                                        justify-center
                                        rounded-full
                                        bg-danger
                                        px-5
                                        py-2.5
                                        text-sm
                                        font-semibold
                                        text-white
                                        shadow-sm
                                        transition
                                        hover:opacity-90
                                        focus:outline-none
                                        focus:ring-2
                                        focus:ring-danger/40
                                        focus:ring-offset-2
                                    "
                                >
                                    Supprimer
                                </button>

                            </form>

                        </div>
                    </article>

                @endforeach

            </div>


            {{-- =================================================
                 PAGINATION
            ================================================== --}}
            @if ($budgets->hasPages())

                <div class="pt-2">

                    {{ $budgets->links() }}

                </div>

            @endif

        @endif

    </div>

</x-app-layout>
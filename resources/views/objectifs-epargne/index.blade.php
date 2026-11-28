<x-app-layout>

    {{-- =====================================================
         HEADER
    ====================================================== --}}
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

                <h1 class="text-xl font-semibold text-ink">
                    Objectifs d'épargne
                </h1>

                <p class="mt-1 text-sm text-muted">
                    Planifiez vos projets et suivez votre progression.
                </p>

            </div>


            <a
                href="{{ route('objectifs-epargne.create') }}"
                class="btn-primary"
            >
                + Nouvel objectif
            </a>

        </div>

    </x-slot>


    <div class="space-y-6">

        {{-- =================================================
             MESSAGES
        ================================================== --}}
        <x-flash-messages />


        {{-- =================================================
             AUCUN OBJECTIF
        ================================================== --}}
        @if ($objectifs->count() === 0)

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
                        Donnez un objectif à votre épargne
                    </p>

                    <p
                        class="
                            mt-3
                            text-sm
                            leading-6
                            text-slate-300
                        "
                    >
                        Définissez un projet, un montant cible
                        et une date limite.

                        Créer un objectif ne déplace aucun argent :
                        votre épargne commencera seulement lorsque
                        vous utiliserez l'action Épargner.
                    </p>


                    <a
                        href="{{ route('objectifs-epargne.create') }}"
                        class="
                            btn-primary
                            mt-6
                            inline-flex
                        "
                    >
                        Créer mon premier objectif
                    </a>

                </div>

            </section>


        @else

            {{-- =================================================
                 LISTE DES OBJECTIFS
            ================================================== --}}
            <div
                class="
                    grid
                    gap-5
                    md:grid-cols-2
                    xl:grid-cols-3
                "
            >

                @foreach ($objectifs as $item)

                    @php

                        $objectif =
                            $item['objectif'];

                        $progressionReelle =
                            (float) $item[
                                'progression'
                            ];

                        /*
                         * La progression réelle peut dépasser 100 %.
                         * Pour la largeur de la barre, on limite
                         * l'affichage à 100 %.
                         */
                        $progressionBarre =
                            min(
                                $progressionReelle,
                                100
                            );

                        $estAtteint =
                            $item[
                                'est_atteint'
                            ];

                    @endphp


                    {{-- =========================================
                         CARTE OBJECTIF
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

                        {{-- =====================================
                             NOM + STATUT
                        ====================================== --}}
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
                                    {{ $objectif->nom }}
                                </h2>


                                <p
                                    class="
                                        mt-1
                                        text-sm
                                        text-muted
                                    "
                                >
                                    Échéance :

                                    {{ $objectif
                                        ->date_limite
                                        ->locale('fr')
                                        ->translatedFormat('d F Y')
                                    }}
                                </p>

                            </div>


                            {{-- Statut --}}
                            @if ($estAtteint)

                                <span
                                    class="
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


                        {{-- =====================================
                             MONTANTS
                        ====================================== --}}
                        <div
                            class="
                                mt-6
                                grid
                                grid-cols-2
                                gap-4
                            "
                        >

                            {{-- Montant épargné --}}
                            <div>

                                <p class="text-xs text-muted">
                                    Épargné
                                </p>

                                <p
                                    class="
                                        mt-1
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
                                </p>

                            </div>


                            {{-- Montant cible --}}
                            <div>

                                <p class="text-xs text-muted">
                                    Objectif
                                </p>

                                <p
                                    class="
                                        mt-1
                                        font-semibold
                                        text-ink
                                    "
                                >
                                    {{ number_format(
                                        (float) $objectif->montant_cible,
                                        3,
                                        ',',
                                        ' '
                                    ) }}
                                    DT
                                </p>

                            </div>


                            {{-- Progression --}}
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


                        {{-- =====================================
                             BARRE DE PROGRESSION
                        ====================================== --}}
                        <div class="mt-5">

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
                                        h-full
                                        rounded-full
                                        transition-all
                                        duration-300

                                        {{ $estAtteint
                                            ? 'bg-primary'
                                            : 'bg-violet'
                                        }}
                                    "
                                    style="
                                        width: {{ $progressionBarre }}%;
                                    "
                                >
                                </div>

                            </div>

                        </div>


                        {{-- =====================================
                             ACTIONS
                        ====================================== --}}
                        <div
                            class="
                                mt-auto
                                flex
                                flex-wrap
                                items-center
                                justify-end
                                gap-3
                                pt-6
                            "
                        >

                            {{-- Voir détail --}}
                            <a
                                href="{{ route(
                                    'objectifs-epargne.show',
                                    $objectif
                                ) }}"
                                class="btn-primary"
                            >
                                Voir détail
                            </a>


                            {{-- Modifier --}}
                            <a
                                href="{{ route(
                                    'objectifs-epargne.edit',
                                    $objectif
                                ) }}"
                                class="btn-glass"
                            >
                                Modifier
                            </a>


                            {{-- Supprimer --}}
                            <form
                                method="POST"
                                action="{{ route(
                                    'objectifs-epargne.destroy',
                                    $objectif
                                ) }}"
                                onsubmit="
                                    return confirm(
                                        'Supprimer cet objectif ? Le montant encore épargné sera automatiquement restitué.'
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
            @if ($objectifs->hasPages())

                <div class="pt-2">

                    {{ $objectifs->links() }}

                </div>

            @endif

        @endif

    </div>

</x-app-layout>

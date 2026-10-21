<x-app-layout>

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <x-slot name="header">

        <div>

            <a
                href="{{ route(
                    'objectifs-epargne.index'
                ) }}"
                class="
                    text-sm
                    font-medium
                    text-primary
                    hover:underline
                "
            >
                ← Objectifs d'épargne
            </a>

            <h1
                class="
                    mt-2
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Créer un objectif d'épargne
            </h1>

            <p class="mt-1 text-sm text-muted">
                Définissez un montant cible et une date limite.
            </p>

        </div>

    </x-slot>


    <div class="max-w-3xl space-y-6">

        <x-flash-messages />


        {{-- =================================================
             FORMULAIRE
        ================================================== --}}
        <section class="app-card p-6 sm:p-7">

            <div class="mb-6">

                <h2
                    class="
                        text-lg
                        font-semibold
                        text-ink
                    "
                >
                    Détails de l'objectif
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Le montant actuellement épargné commencera automatiquement à 0 DT.
                </p>

            </div>


            @include(
                'objectifs-epargne._form',
                [
                    'action' =>
                        route(
                            'objectifs-epargne.store'
                        ),

                    'method' =>
                        'POST',

                    'submitLabel' =>
                        'Créer l’objectif',

                    'objectif' =>
                        null,
                ]
            )

        </section>


        {{-- =================================================
             INFORMATION
        ================================================== --}}
        <section
            class="
                rounded-[22px]
                border
                border-violet/30
                bg-violet-soft/50
                p-5
            "
        >

            <h2 class="font-semibold text-ink">
                À savoir
            </h2>

            <p
                class="
                    mt-2
                    text-sm
                    leading-6
                    text-muted
                "
            >
                Créer un objectif ne retire aucun argent de votre
                solde. Le mouvement financier commencera uniquement
                lorsque vous utiliserez l'action
                <strong>Épargner</strong>.
            </p>

        </section>

    </div>

</x-app-layout>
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
                Modifier l'objectif
            </h1>

            <p class="mt-1 text-sm text-muted">
                {{ $objectif->nom }}
            </p>

        </div>

    </x-slot>


    <div class="max-w-3xl space-y-6">

        <x-flash-messages />


        {{-- =================================================
             FORMULAIRE
        ================================================== --}}
        <section class="app-card p-6 sm:p-7">

            <h2
                class="
                    mb-6
                    text-lg
                    font-semibold
                    text-ink
                "
            >
                Informations de l'objectif
            </h2>


            @include(
                'objectifs-epargne._form',
                [
                    'action' =>
                        route(
                            'objectifs-epargne.update',
                            $objectif
                        ),

                    'method' =>
                        'PUT',

                    'submitLabel' =>
                        'Enregistrer les modifications',

                    'objectif' =>
                        $objectif,
                ]
            )

        </section>


        {{-- =================================================
             SUPPRESSION
        ================================================== --}}
        <section
            class="
                rounded-[22px]
                border
                border-danger/40
                bg-danger-soft/30
                p-6
            "
        >

            <h2
                class="
                    text-lg
                    font-semibold
                    text-danger
                "
            >
                Supprimer cet objectif
            </h2>

            <p
                class="
                    mt-2
                    text-sm
                    leading-6
                    text-muted
                "
            >
                Si de l'argent reste encore dans cet objectif,
                il sera automatiquement restitué au solde disponible
                avant l'archivage de l'objectif.

                Les transactions déjà créées resteront dans
                l'historique.
            </p>


            <form
                method="POST"
                action="{{ route(
                    'objectifs-epargne.destroy',
                    $objectif
                ) }}"
                class="mt-5"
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
                    "
                >
                    Supprimer l'objectif
                </button>

            </form>

        </section>

    </div>

</x-app-layout>
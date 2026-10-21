<x-app-layout>

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <x-slot name="header">

        <div>

            <a
                href="{{ route('budgets.index') }}"
                class="text-sm font-medium text-primary hover:underline"
            >
                ← Budgets
            </a>

            <h1 class="mt-2 text-xl font-semibold text-ink">
                Modifier le budget
            </h1>

            <p class="mt-1 text-sm text-muted">
                {{ $budget->categorie->nom }}
                ·
                {{ \Carbon\Carbon::createFromFormat(
                    'Y-m',
                    $budget->mois
                )->locale('fr')->translatedFormat('F Y') }}
            </p>

        </div>

    </x-slot>


    <div class="max-w-3xl space-y-6">

        {{-- =================================================
             MESSAGES
        ================================================== --}}
        <x-flash-messages />


        {{-- =================================================
             FORMULAIRE DE MODIFICATION
        ================================================== --}}
        <section class="app-card p-6 sm:p-7">

            <div class="mb-6">

                <h2 class="text-lg font-semibold text-ink">
                    Détails du budget
                </h2>

                <p class="mt-1 text-sm text-muted">
                    Modifiez les informations du budget.
                </p>

            </div>


            @include(
                'budgets._form',
                [
                    'action' => route(
                        'budgets.update',
                        $budget
                    ),

                    'method' => 'PUT',

                    'submitLabel' =>
                        'Enregistrer les modifications',

                    'budget' => $budget,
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

            <p class="mt-2 text-sm leading-6 text-muted">
                Modifier un budget ne modifie jamais votre solde.
                Les montants utilisé, restant et la progression
                sont recalculés automatiquement à partir des
                dépenses manuelles correspondantes.
            </p>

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

            <h2 class="text-lg font-semibold text-danger">
                Supprimer ce budget
            </h2>

            <p class="mt-2 text-sm leading-6 text-muted">
                Le budget sera archivé.

                Les transactions existantes ne seront pas supprimées
                et votre solde disponible ne sera pas modifié.
            </p>


            <form
                method="POST"
                action="{{ route(
                    'budgets.destroy',
                    $budget
                ) }}"
                class="mt-5"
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
                    Supprimer le budget
                </button>

            </form>

        </section>

    </div>

</x-app-layout>
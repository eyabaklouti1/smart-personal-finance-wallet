<x-app-layout>

    <x-slot name="header">

        <div>

            <a
                href="{{ route('budgets.index') }}"
                class="text-sm font-medium text-primary hover:underline"
            >
                ← Budgets
            </a>

            <h1 class="mt-2 text-xl font-semibold text-ink">
                Créer un budget
            </h1>

            <p class="mt-1 text-sm text-muted">
                Fixe une limite de dépenses pour une catégorie et un mois.
            </p>

        </div>

    </x-slot>


    <div class="max-w-3xl space-y-6">

        <x-flash-messages />

        <section class="app-card p-6 sm:p-7">

            <h2 class="text-lg font-semibold text-ink">
                Détails du budget
            </h2>

            <div class="mt-6">

                @include(
                    'budgets._form',
                    [
                        'action' => route('budgets.store'),
                        'method' => 'POST',
                        'submitLabel' => 'Créer le budget',
                        'budget' => null,
                    ]
                )

            </div>

        </section>


        <section
            class="
                rounded-[22px]
                border
                border-violet/30
                bg-violet-soft/50
                p-5
            "
        >
            <p class="font-semibold text-ink">
                À savoir
            </p>

            <p class="mt-2 text-sm text-muted">
                Créer un budget ne modifie pas ton solde.
                Le montant utilisé est calculé automatiquement
                à partir des dépenses manuelles de la catégorie
                pendant le mois sélectionné.
            </p>
        </section>

    </div>

</x-app-layout>
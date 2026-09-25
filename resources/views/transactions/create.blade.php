<x-app-layout>

    <x-slot name="header">

        <div>

            <a
                href="{{ route('transactions.index') }}"
                class="
                    text-sm
                    font-medium
                    text-primary
                    hover:underline
                "
            >
                ← Transactions
            </a>


            <h1
                class="
                    mt-2
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Ajouter une transaction
            </h1>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                Enregistre manuellement
                un revenu ou une dépense.
            </p>

        </div>

    </x-slot>


    <div class="max-w-3xl">

        <section
            class="
                app-card
                p-6
                sm:p-7
            "
        >

            <h2
                class="
                    text-lg
                    font-semibold
                    text-ink
                "
            >
                Détails
            </h2>


            <div class="mt-6">

                @include(
                    'transactions._form',
                    [
                        'action' =>
                            route('transactions.store'),

                        'method' =>
                            'POST',

                        'submitLabel' =>
                            'Enregistrer la transaction',

                        'transaction' =>
                            null,
                    ]
                )

            </div>

        </section>

    </div>

</x-app-layout>
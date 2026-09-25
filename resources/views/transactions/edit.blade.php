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
                Modifier la transaction
            </h1>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                {{ $transaction->description }}
            </p>

        </div>

    </x-slot>



    <div
        class="
            max-w-3xl
            space-y-6
        "
    >

        <x-flash-messages />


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
                            route(
                                'transactions.update',
                                $transaction
                            ),

                        'method' =>
                            'PUT',

                        'submitLabel' =>
                            'Enregistrer les modifications',

                        'transaction' =>
                            $transaction,
                    ]
                )

            </div>

        </section>



        {{-- Suppression --}}
        <section
            class="
                rounded-[22px]
                border
                border-danger/50
                bg-white/70
                p-6
                backdrop-blur-xl
            "
        >

            <h2
                class="
                    text-lg
                    font-semibold
                    text-danger
                "
            >
                Supprimer cette transaction
            </h2>


            <p
                class="
                    mt-2
                    text-sm
                    text-muted
                "
            >
                Cette action est définitive.
            </p>


            <form
                method="POST"
                action="{{ route(
                    'transactions.destroy',
                    $transaction
                ) }}"
                class="mt-5"
                onsubmit="
                    return confirm(
                        'Supprimer définitivement cette transaction ?'
                    )
                "
            >

                @csrf
                @method('DELETE')


                <button
                    type="submit"
                    class="btn-danger"
                >
                    Supprimer la transaction
                </button>

            </form>

        </section>

    </div>

</x-app-layout>
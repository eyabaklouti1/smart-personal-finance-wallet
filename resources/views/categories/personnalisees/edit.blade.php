<x-app-layout>

    <x-slot name="header">

        <div>

            <a
                href="{{ route(
                    'categories-personnalisees.index'
                ) }}"
                class="
                    text-sm
                    font-medium
                    text-primary
                "
            >
                ← Catégories
            </a>

            <h1
                class="
                    mt-2
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Modifier la catégorie
            </h1>

        </div>

    </x-slot>


    <div class="max-w-2xl">

        <section
            class="
                app-card
                p-7
            "
        >

            @include(
                'categories.personnalisees._form',
                [
                    'action' =>
                        route(
                            'categories-personnalisees.update',
                            $categorie
                        ),

                    'method' =>
                        'PUT',

                    'submitLabel' =>
                        'Enregistrer',

                    'categorie' =>
                        $categorie,
                ]
            )

        </section>

    </div>

</x-app-layout>
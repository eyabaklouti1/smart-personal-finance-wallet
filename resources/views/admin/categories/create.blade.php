<x-app-layout>

    <x-slot name="header">

        <div>

            <a
                href="{{route('admin.categories-globales.index') }}"
                class="
                    text-sm
                    font-medium
                    text-primary
                "
            >
                ← Catégories globales
            </a>

            <h1
                class="
                    mt-2
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Ajouter une catégorie globale
            </h1>

        </div>

    </x-slot>


    <div class="max-w-2xl">

        <section class="app-card p-7">

            @include(
                'admin.categories._form',
                [
                    'action' =>
                        route('admin.categories-globales.store') ,

                    'method' =>
                        'POST',

                    'submitLabel' =>
                        'Ajouter la catégorie',

                    'categorie' =>
                        null,
                ]
            )

        </section>

    </div>

</x-app-layout>
<x-app-layout>

    <x-slot name="header">
        <h2>
            Ajouter une catégorie personnalisée
        </h2>
    </x-slot>

    <div>

        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form
            method="POST"
            action="{{ route(
                'categories-personnalisees.store'
            ) }}"
        >
            @csrf

            @include(
                'categories.personnalisees._form'
            )

            <button type="submit">
                Ajouter
            </button>

            <a
                href="{{ route(
                    'categories-personnalisees.index'
                ) }}"
            >
                Annuler
            </a>

        </form>

    </div>

</x-app-layout>
<x-app-layout>

    <x-slot name="header">
        <h2>
            Modifier la catégorie personnalisée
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
                'categories-personnalisees.update',
                $categorie->id
            ) }}"
        >
            @csrf
            @method('PUT')

            @include(
                'categories.personnalisees._form'
            )

            <button type="submit">
                Enregistrer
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
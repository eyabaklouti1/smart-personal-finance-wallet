<x-app-layout>

    <x-slot name="header">
        <h2>
            Modifier la catégorie globale
        </h2>
    </x-slot>

    <div>

        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route(
                'admin.categories-globales.update',
                $categorie->id
            ) }}"
        >
            @csrf
            @method('PUT')

            @include('admin.categories._form')

            <button type="submit">
                Enregistrer
            </button>

            <a href="{{ route(
                'admin.categories-globales.index'
            ) }}">
                Annuler
            </a>

        </form>

    </div>

</x-app-layout>
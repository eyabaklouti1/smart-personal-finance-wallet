<x-app-layout>

    <x-slot name="header">
        <h2>
            Mes catégories personnalisées
        </h2>
    </x-slot>

    <div>

        @if (session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif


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


        <div>
            <a
                href="{{ route(
                    'categories-personnalisees.create'
                ) }}"
            >
                Ajouter une catégorie
            </a>
        </div>


        <hr>


        @if ($categories->count() > 0)

            <table border="1">

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>


                <tbody>

                    @foreach ($categories as $categorie)

                        <tr>

                            <td>
                                {{ $categorie->nom }}
                            </td>


                            <td>

                                <a
                                    href="{{ route(
                                        'categories-personnalisees.edit',
                                        $categorie->id
                                    ) }}"
                                >
                                    Modifier
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route(
                                        'categories-personnalisees.destroy',
                                        $categorie->id
                                    ) }}"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="
                                            return confirm(
                                                'Supprimer cette catégorie ?'
                                            )
                                        "
                                    >
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <p>
                Vous n'avez aucune catégorie personnalisée.
            </p>

        @endif

    </div>

</x-app-layout>
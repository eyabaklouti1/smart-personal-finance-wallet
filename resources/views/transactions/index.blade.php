<x-app-layout>

    <x-slot name="header">
        <h2>
            Historique des transactions
        </h2>
    </x-slot>

    <div>

        {{-- Message succès --}}
        @if (session('success'))
            <div>
                {{ session('success') }}
            </div>
        @endif


        {{-- Erreurs --}}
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


        {{-- Ajouter --}}
        <div>
            <a href="{{ route('transactions.create') }}">
                Ajouter une transaction
            </a>
        </div>


        <hr>


        {{-- Filtres --}}
        <h3>
            Filtrer les transactions
        </h3>

        <form
            method="GET"
            action="{{ route('transactions.index') }}"
        >

            {{-- Type --}}
            <div>
                <label for="type">
                    Type
                </label>

                <select
                    name="type"
                    id="type"
                >
                    <option value="">
                        Tous
                    </option>

                    <option
                        value="revenu"
                        @selected(
                            request('type')
                            === 'revenu'
                        )
                    >
                        Revenu
                    </option>

                    <option
                        value="depense"
                        @selected(
                            request('type')
                            === 'depense'
                        )
                    >
                        Dépense
                    </option>
                </select>
            </div>


            {{-- Catégorie --}}
            <div>
                <label for="categorie_id">
                    Catégorie
                </label>

                <select
                    name="categorie_id"
                    id="categorie_id"
                >
                    <option value="">
                        Toutes les catégories
                    </option>

                    @foreach ($categories as $categorie)

                        <option
                            value="{{ $categorie->id }}"
                            @selected(
                                request('categorie_id')
                                == $categorie->id
                            )
                        >
                            {{ $categorie->nom }}
                        </option>

                    @endforeach
                </select>
            </div>


            {{-- Date --}}
            <div>
                <label for="date">
                    Date
                </label>

                <input
                    type="date"
                    name="date"
                    id="date"
                    value="{{ request('date') }}"
                >
            </div>


            <button type="submit">
                Filtrer
            </button>


            <a href="{{ route('transactions.index') }}">
                Réinitialiser
            </a>

        </form>


        <hr>


        {{-- Tableau --}}
        @if ($transactions->count() > 0)

            <table border="1">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>


                <tbody>

                    @foreach ($transactions as $transaction)

                        <tr>

                            <td>
                                {{ $transaction
                                    ->date
                                    ->format('d/m/Y') }}
                            </td>


                            <td>
                                @if (
                                    $transaction
                                        ->type
                                        ->value
                                    === 'revenu'
                                )
                                    Revenu
                                @else
                                    Dépense
                                @endif
                            </td>


                            <td>
                                {{ $transaction
                                    ->categorie
                                    ->nom }}
                            </td>


                            <td>
                                {{ $transaction
                                    ->description ?? '-' }}
                            </td>


                            <td>
                                {{ number_format(
                                    $transaction->montant,
                                    2,
                                    ',',
                                    ' '
                                ) }}
                            </td>


                            <td>

                                <a
                                    href="{{ route(
                                        'transactions.edit',
                                        $transaction->id
                                    ) }}"
                                >
                                    Modifier
                                </a>


                                <form
                                    method="POST"
                                    action="{{ route(
                                        'transactions.destroy',
                                        $transaction->id
                                    ) }}"
                                    style="display:inline;"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="
                                            return confirm(
                                                'Voulez-vous vraiment supprimer cette transaction ?'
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


            <div>
                {{ $transactions->links() }}
            </div>

        @else

            <p>
                Aucune transaction trouvée.
            </p>

        @endif

    </div>

</x-app-layout>
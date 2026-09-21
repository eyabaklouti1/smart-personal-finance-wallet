<x-app-layout>

    <x-slot name="header">
        <h2>
            Modifier la transaction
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
                'transactions.update',
                $transaction->id
            ) }}"
        >
            @csrf
            @method('PUT')

            @include('transactions._form')

            <div>
                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('transactions.index') }}">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</x-app-layout>
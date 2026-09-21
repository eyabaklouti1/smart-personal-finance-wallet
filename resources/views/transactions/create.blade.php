<x-app-layout>

    <x-slot name="header">
        <h2>
            Ajouter une transaction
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
            action="{{ route('transactions.store') }}"
        >
            @csrf

            @include('transactions._form')

            <div>
                <button type="submit">
                    Ajouter
                </button>

                <a href="{{ route('transactions.index') }}">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</x-app-layout>
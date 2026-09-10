<x-guest-layout>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 text-sm text-gray-600">
        Saisissez le code à 6 chiffres reçu par email.
    </div>

    <form
        method="POST"
        action="{{ route('password.code.verify') }}"
    >
        @csrf

        <div>
            <x-input-label
                for="code"
                :value="__('Code de vérification')"
            />

            <x-text-input
                id="code"
                type="text"
                name="code"
                inputmode="numeric"
                maxlength="6"
                class="block mt-1 w-full"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('code')"
                class="mt-2"
            />
        </div>

        <div class="flex justify-end mt-4">

            <x-primary-button>
                Vérifier le code
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
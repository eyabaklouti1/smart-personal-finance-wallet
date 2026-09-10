<x-guest-layout>

    <div class="mb-4 text-sm text-gray-600">
        Saisissez votre adresse email.
        Un code de vérification vous sera envoyé.
    </div>

    @if (session('status'))
        <div class="mb-4 text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('password.email') }}"
    >
        @csrf

        <div>
            <x-input-label
                for="email"
                :value="__('Email')"
            />

            <x-text-input
                id="email"
                type="email"
                name="email"
                class="block mt-1 w-full"
                :value="old('email')"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <div class="flex justify-end mt-4">

            <x-primary-button>
                Envoyer le code
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>
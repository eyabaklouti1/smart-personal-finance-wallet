<x-guest-layout>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nom --}}
        <div>
            <x-input-label
                for="nom"
                :value="__('Nom')"
            />

            <x-text-input
                id="nom"
                class="block mt-1 w-full"
                type="text"
                name="nom"
                :value="old('nom')"
                required
                autofocus
                autocomplete="family-name"
            />

            <x-input-error
                :messages="$errors->get('nom')"
                class="mt-2"
            />
        </div>


        {{-- Prénom --}}
        <div class="mt-4">

            <x-input-label
                for="prenom"
                :value="__('Prénom')"
            />

            <x-text-input
                id="prenom"
                class="block mt-1 w-full"
                type="text"
                name="prenom"
                :value="old('prenom')"
                required
                autocomplete="given-name"
            />

            <x-input-error
                :messages="$errors->get('prenom')"
                class="mt-2"
            />
        </div>


        {{-- Email --}}
        <div class="mt-4">

            <x-input-label
                for="email"
                :value="__('Email')"
            />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>


        {{-- Revenu mensuel --}}
        <div class="mt-4">

            <x-input-label
                for="revenu_mensuel"
                :value="__('Revenu mensuel')"
            />

            <x-text-input
                id="revenu_mensuel"
                class="block mt-1 w-full"
                type="number"
                name="revenu_mensuel"
                :value="old('revenu_mensuel')"
                required
                min="0"
                step="0.01"
            />

            <x-input-error
                :messages="$errors->get('revenu_mensuel')"
                class="mt-2"
            />
        </div>

        {{-- Solde initial --}}
        <div class="mt-4">

            <x-input-label
                for="solde"
                :value="__('Solde initial')"
            />

            <x-text-input
                id="solde"
                class="block mt-1 w-full"
                type="number"
                name="solde"
                :value="old('solde', 0)"
                required
                min="0"
                step="0.01"
            />

            <x-input-error
                :messages="$errors->get('solde')"
                class="mt-2"
            />

        </div>

        {{-- Mot de passe --}}
        <div class="mt-4">

            <x-input-label
                for="password"
                :value="__('Mot de passe')"
            />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>


        {{-- Confirmation mot de passe --}}
        <div class="mt-4">

            <x-input-label
                for="password_confirmation"
                :value="__('Confirmer le mot de passe')"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />

        </div>


        {{-- Afficher les mots de passe --}}
        <div class="mt-3 flex items-center">

            <input
                id="show_password"
                type="checkbox"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                onclick="togglePasswords()"
            >

            <label
                for="show_password"
                class="ms-2 text-sm text-gray-600"
            >
                Afficher les mots de passe
            </label>

        </div>
        {{-- Boutons --}}
        <div class="flex items-center justify-end mt-6">

            <a
                class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}"
            >
                {{ __('Déjà inscrit ?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('S’inscrire') }}
            </x-primary-button>

        </div>

    </form>

</x-guest-layout>

<script>
    function togglePasswords() {

        const password =
            document.getElementById('password');

        const confirmation =
            document.getElementById('password_confirmation');

        const checkbox =
            document.getElementById('show_password');

        if (checkbox.checked) {
            password.type = 'text';
            confirmation.type = 'text';
        } else {
            password.type = 'password';
            confirmation.type = 'password';
        }
    }
</script>
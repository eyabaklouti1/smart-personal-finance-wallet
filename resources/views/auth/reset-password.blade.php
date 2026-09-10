<x-guest-layout>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        {{-- Nouveau mot de passe --}}
        <div>
            <x-input-label
                for="password"
                :value="__('Nouveau mot de passe')"
            />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>


        {{-- Confirmation du nouveau mot de passe --}}
        <div class="mt-4">

            <x-input-label
                for="password_confirmation"
                :value="__('Confirmer le nouveau mot de passe')"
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
                id="show_reset_passwords"
                type="checkbox"
                onclick="toggleResetPasswords()"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            >

            <label
                for="show_reset_passwords"
                class="ms-2 text-sm text-gray-600"
            >
                Afficher les mots de passe
            </label>

        </div>


        {{-- Bouton de réinitialisation --}}
        <div class="flex items-center justify-end mt-4">

            <x-primary-button>
                {{ __('Réinitialiser le mot de passe') }}
            </x-primary-button>

        </div>

    </form>


    {{-- Script afficher / masquer les mots de passe --}}
    <script>
        function toggleResetPasswords() {

            const password =
                document.getElementById('password');

            const confirmation =
                document.getElementById('password_confirmation');

            const checkbox =
                document.getElementById('show_reset_passwords');

            if (checkbox.checked) {

                password.type = 'text';
                confirmation.type = 'text';

            } else {

                password.type = 'password';
                confirmation.type = 'password';

            }
        }
    </script>

</x-guest-layout>
<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Changer le mot de passe
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Utilisez un mot de passe sécurisé pour protéger votre compte.
        </p>
    </header>

    <form
        method="post"
        action="{{ route('password.update') }}"
        class="mt-6 space-y-6"
    >
        @csrf
        @method('put')


        {{-- Mot de passe actuel --}}
        <div>
            <x-input-label
                for="current_password"
                :value="__('Mot de passe actuel')"
            />

            <x-text-input
                id="current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>


        {{-- Nouveau mot de passe --}}
        <div>
            <x-input-label
                for="password"
                :value="__('Nouveau mot de passe')"
            />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />
        </div>


        {{-- Confirmation --}}
        <div>
            <x-input-label
                for="password_confirmation"
                :value="__('Confirmer le nouveau mot de passe')"
            />

            <x-text-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>


        {{-- Afficher les mots de passe --}}
        <div class="flex items-center">

            <input
                id="show_profile_passwords"
                type="checkbox"
                class="rounded border-gray-300"
                onclick="toggleProfilePasswords()"
            >

            <label
                for="show_profile_passwords"
                class="ms-2 text-sm text-gray-600"
            >
                Afficher les mots de passe
            </label>

        </div>


        <div class="flex items-center gap-4">

            <x-primary-button>
                Modifier le mot de passe
            </x-primary-button>


            @if (session('status') === 'password-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    Mot de passe modifié.
                </p>

            @endif

        </div>

    </form>


    <script>
        function toggleProfilePasswords() {

            const currentPassword =
                document.getElementById('current_password');

            const newPassword =
                document.getElementById('password');

            const confirmation =
                document.getElementById('password_confirmation');

            const checkbox =
                document.getElementById('show_profile_passwords');

            const type =
                checkbox.checked ? 'text' : 'password';

            currentPassword.type = type;
            newPassword.type = type;
            confirmation.type = type;
        }
    </script>
</section>
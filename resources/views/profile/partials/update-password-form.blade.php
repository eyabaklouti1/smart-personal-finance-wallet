<section>


    <header>

        <h2
            class="
                text-lg
                font-semibold
                text-ink
            "
        >
            Changer le mot de passe
        </h2>


        <p
            class="
                mt-1
                text-sm
                text-muted
            "
        >
            Utilise un mot de passe
            suffisamment long et sécurisé.
        </p>

    </header>



    <form
        method="POST"
        action="{{ route('password.update') }}"
        class="
            mt-6
            max-w-xl
            space-y-5
        "
    >

        @csrf
        @method('put')



        <div>

            <label
                for="update_password_current_password"
                class="app-label"
            >
                Mot de passe actuel
            </label>


            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="app-input"
            >


            @error(
                'current_password',
                'updatePassword'
            )

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        <div>

            <label
                for="update_password_password"
                class="app-label"
            >
                Nouveau mot de passe
            </label>


            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="app-input"
            >


            @error(
                'password',
                'updatePassword'
            )

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        <div>

            <label
                for="update_password_password_confirmation"
                class="app-label"
            >
                Confirmer le mot de passe
            </label>


            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="app-input"
            >

        </div>



        <div
            class="
                flex
                items-center
                gap-4
            "
        >

            <button
                type="submit"
                class="btn-primary"
            >
                Changer le mot de passe
            </button>


            @if (
                session('status')
                === 'password-updated'
            )

                <span
                    class="
                        text-sm
                        text-primary
                    "
                >
                    Mot de passe modifié.
                </span>

            @endif

        </div>

    </form>

</section>
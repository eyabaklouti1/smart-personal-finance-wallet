<x-guest-layout>


    {{-- ========================================================= --}}
    {{-- TITRE --}}
    {{-- ========================================================= --}}

    <div>

        <h2
            class="
                text-3xl
                font-semibold
                tracking-tight
                text-ink
            "
        >
            Se connecter
        </h2>


        <p
            class="
                mt-3
                text-sm
                text-muted
            "
        >
            Pas encore de compte ?

            @if (Route::has('register'))

                <a
                    href="{{ route('register') }}"
                    class="auth-link"
                >
                    Créer un compte
                </a>

            @endif

        </p>

    </div>



    {{-- ========================================================= --}}
    {{-- MESSAGE SESSION --}}
    {{-- ========================================================= --}}

    @if (session('status'))

        <div
            class="
                mt-6
                rounded-2xl
                border-l-4
                border-primary
                bg-primary-soft
                px-4
                py-3
                text-sm
                text-primary
            "
        >
            {{ session('status') }}
        </div>

    @endif



    {{-- ========================================================= --}}
    {{-- ERREURS GÉNÉRALES --}}
    {{-- ========================================================= --}}

    @if ($errors->any())

        <div
            class="
                mt-6
                rounded-2xl
                border-l-4
                border-danger
                bg-danger-soft
                px-4
                py-3
            "
        >

            <p
                class="
                    text-sm
                    font-medium
                    text-danger
                "
            >
                Vérifie les informations saisies.
            </p>

        </div>

    @endif



    {{-- ========================================================= --}}
    {{-- FORMULAIRE --}}
    {{-- ========================================================= --}}

    <form
        method="POST"
        action="{{ route('login') }}"
        class="
            mt-8
            space-y-6
        "
    >

        @csrf



        {{-- EMAIL --}}
        <div>

            <label
                for="email"
                class="auth-label"
            >
                Email
            </label>


            <input
                id="email"
                name="email"
                type="email"

                value="{{ old('email') }}"

                required
                autofocus
                autocomplete="username"

                placeholder="nom@exemple.com"

                class="auth-input"
            >


            @error('email')

                <p class="auth-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- MOT DE PASSE --}}
        <div>

            <label
                for="password"
                class="auth-label"
            >
                Mot de passe
            </label>


            <input
                id="password"
                name="password"
                type="password"

                required
                autocomplete="current-password"

                placeholder="••••••••"

                class="auth-input"
            >


            @error('password')

                <p class="auth-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- OPTIONS --}}
        <div
            class="
                flex
                flex-col
                gap-4
                sm:flex-row
                sm:items-center
                sm:justify-between
            "
        >


            {{-- Remember --}}
            <label
                for="remember_me"
                class="
                    inline-flex
                    cursor-pointer
                    items-center
                    gap-3
                "
            >

                <input
                    id="remember_me"
                    name="remember"
                    type="checkbox"

                    class="
                        h-4
                        w-4
                        rounded
                        border-line
                        text-primary
                        focus:ring-primary
                    "
                >

                <span
                    class="
                        text-sm
                        text-muted
                    "
                >
                    Rester connecté
                </span>

            </label>



            {{-- Forgot password --}}
            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="auth-link"
                >
                    Mot de passe oublié ?
                </a>

            @endif

        </div>



        {{-- SUBMIT --}}
        <button
            type="submit"
            class="
                btn-primary
                w-full
                py-3.5
                text-base
            "
        >
            Se connecter
        </button>

    </form>



    {{-- Retour Home --}}
    <div
        class="
            mt-8
            text-center
        "
    >

        <a
            href="{{ route('home') }}"
            class="
                text-sm
                text-muted
                transition
                hover:text-ink
            "
        >
            ← Retour à l'accueil
        </a>

    </div>


</x-guest-layout>
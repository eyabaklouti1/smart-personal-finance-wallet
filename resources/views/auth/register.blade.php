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
            Créer un compte
        </h2>


        <p
            class="
                mt-3
                text-sm
                text-muted
            "
        >
            Déjà inscrit ?

            <a
                href="{{ route('login') }}"
                class="auth-link"
            >
                Se connecter
            </a>

        </p>

    </div>



    {{-- ========================================================= --}}
    {{-- ERREURS --}}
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
                Certains champs doivent être corrigés.
            </p>

        </div>

    @endif



    {{-- ========================================================= --}}
    {{-- FORMULAIRE --}}
    {{-- ========================================================= --}}

    <form
        method="POST"
        action="{{ route('register') }}"
        class="
            mt-8
            space-y-5
        "
    >

        @csrf



        {{-- PRÉNOM + NOM --}}
        <div
            class="
                grid
                gap-5
                sm:grid-cols-2
            "
        >


            {{-- Prénom --}}
            <div>

                <label
                    for="prenom"
                    class="auth-label"
                >
                    Prénom
                </label>


                <input
                    id="prenom"
                    name="prenom"
                    type="text"

                    value="{{ old('prenom') }}"

                    required
                    autofocus
                    autocomplete="given-name"

                    placeholder="Prénom"

                    class="auth-input"
                >


                @error('prenom')

                    <p class="auth-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>



            {{-- Nom --}}
            <div>

                <label
                    for="nom"
                    class="auth-label"
                >
                    Nom
                </label>


                <input
                    id="nom"
                    name="nom"
                    type="text"

                    value="{{ old('nom') }}"

                    required
                    autocomplete="family-name"

                    placeholder="Nom"

                    class="auth-input"
                >


                @error('nom')

                    <p class="auth-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>

        </div>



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
                autocomplete="email"

                placeholder="nom@exemple.com"

                class="auth-input"
            >


            @error('email')

                <p class="auth-error">
                    {{ $message }}
                </p>

            @enderror

        </div>
        {{-- REVENU MENSUEL + SOLDE --}}
<div
    class="
        grid
        gap-5
        sm:grid-cols-2
    "
>

    {{-- Revenu mensuel --}}
    <div>

        <label
            for="revenu_mensuel"
            class="auth-label"
        >
            Revenu mensuel
        </label>

        <div class="relative">

            <input
                id="revenu_mensuel"
                name="revenu_mensuel"
                type="number"

                value="{{ old('revenu_mensuel') }}"

                min="0"
                step="0.001"

                required

                placeholder="Ex : 2500.000"

                class="
                    auth-input
                    pr-14
                "
            >

            <span
                class="
                    pointer-events-none
                    absolute
                    right-4
                    top-1/2
                    -translate-y-1/2
                    text-sm
                    font-medium
                    text-muted
                "
            >
                DT
            </span>

        </div>

        @error('revenu_mensuel')

            <p class="auth-error">
                {{ $message }}
            </p>

        @enderror

    </div>


    {{-- Solde --}}
    <div>

        <label
            for="solde"
            class="auth-label"
        >
            Solde actuel
        </label>

        <div class="relative">

            <input
                id="solde"
                name="solde"
                type="number"

                value="{{ old('solde') }}"

                step="0.001"

                required

                placeholder="Ex : 1200.000"

                class="
                    auth-input
                    pr-14
                "
            >

            <span
                class="
                    pointer-events-none
                    absolute
                    right-4
                    top-1/2
                    -translate-y-1/2
                    text-sm
                    font-medium
                    text-muted
                "
            >
                DT
            </span>

        </div>

        @error('solde')

            <p class="auth-error">
                {{ $message }}
            </p>

        @enderror

    </div>

</div>



        {{-- PASSWORD --}}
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
                autocomplete="new-password"

                placeholder="••••••••"

                class="auth-input"
            >


            @error('password')

                <p class="auth-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- CONFIRMATION --}}
        <div>

            <label
                for="password_confirmation"
                class="auth-label"
            >
                Confirmer le mot de passe
            </label>


            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"

                required
                autocomplete="new-password"

                placeholder="••••••••"

                class="auth-input"
            >

        </div>



        {{-- INFORMATION --}}
        <div
            class="
                rounded-2xl
                border
                border-white/70
                bg-white/45
                px-4
                py-3
                text-sm
                leading-6
                text-muted
                backdrop-blur-xl
            "
        >
            En créant ton compte, tu pourras enregistrer
            tes transactions et organiser tes finances
            depuis ton espace personnel.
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
            Créer mon compte
        </button>

    </form>



    {{-- Retour --}}
    <div
        class="
            mt-7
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
<section>


    <header>

        <h2
            class="
                text-lg
                font-semibold
                text-ink
            "
        >
            Informations personnelles
        </h2>


        <p
            class="
                mt-1
                text-sm
                text-muted
            "
        >
            Mets à jour les informations
            associées à ton compte.
        </p>

    </header>



    <form
        method="POST"
        action="{{ route('profile.update') }}"
        class="
            mt-6
            space-y-5
        "
    >

        @csrf
        @method('patch')



        {{-- NOM + PRÉNOM --}}
        <div
            class="
                grid
                gap-5
                sm:grid-cols-2
            "
        >


            <div>

                <label
                    for="prenom"
                    class="app-label"
                >
                    Prénom
                </label>

                <input
                    id="prenom"
                    name="prenom"
                    type="text"
                    value="{{ old(
                        'prenom',
                        $user->prenom
                    ) }}"
                    required
                    autocomplete="given-name"
                    class="app-input"
                >

                @error('prenom')

                    <p class="app-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>



            <div>

                <label
                    for="nom"
                    class="app-label"
                >
                    Nom
                </label>

                <input
                    id="nom"
                    name="nom"
                    type="text"
                    value="{{ old(
                        'nom',
                        $user->nom
                    ) }}"
                    required
                    autocomplete="family-name"
                    class="app-input"
                >

                @error('nom')

                    <p class="app-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>

        </div>



        {{-- EMAIL --}}
        <div>

            <label
                for="email"
                class="app-label"
            >
                Email
            </label>


            <input
                id="email"
                name="email"
                type="email"
                value="{{ old(
                    'email',
                    $user->email
                ) }}"
                required
                autocomplete="email"
                class="app-input"
            >


            @error('email')

                <p class="app-error">
                    {{ $message }}
                </p>

            @enderror

        </div>



        {{-- FINANCES USER UNIQUEMENT --}}
        @if ($user->isUtilisateur())

            <div
                class="
                    grid
                    gap-5
                    sm:grid-cols-2
                "
            >


                <div>

                    <label
                        for="revenu_mensuel"
                        class="app-label"
                    >
                        Revenu mensuel
                    </label>


                    <div class="relative">

                        <input
                            id="revenu_mensuel"
                            name="revenu_mensuel"
                            type="number"
                            step="0.001"
                            min="0"

                            value="{{ old(
                                'revenu_mensuel',
                                $user->revenu_mensuel
                            ) }}"

                            required

                            class="
                                app-input
                                pr-14
                            "
                        >


                        <span
                            class="
                                pointer-events-none
                                absolute
                                right-4
                                top-[42px]
                                text-sm
                                text-muted
                            "
                        >
                            DT
                        </span>

                    </div>


                    @error('revenu_mensuel')

                        <p class="app-error">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                <div>

                    <label
                        for="solde"
                        class="app-label"
                    >
                        Solde de départ
                    </label>


                    <div class="relative">

                        <input
                            id="solde"
                            name="solde"
                            type="number"
                            step="0.001"

                            value="{{ old(
                                'solde',
                                $user->solde
                            ) }}"

                            required

                            class="
                                app-input
                                pr-14
                            "
                        >


                        <span
                            class="
                                pointer-events-none
                                absolute
                                right-4
                                top-[42px]
                                text-sm
                                text-muted
                            "
                        >
                            DT
                        </span>

                    </div>


                    @error('solde')

                        <p class="app-error">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

            </div>

        @endif



        {{-- BUTTON --}}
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
                Enregistrer
            </button>


            @if (
                session('status')
                === 'profile-updated'
            )

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="
                        setTimeout(
                            () => show = false,
                            2500
                        )
                    "
                    class="
                        text-sm
                        font-medium
                        text-primary
                    "
                >
                    Enregistré
                </p>

            @endif

        </div>

    </form>

</section>
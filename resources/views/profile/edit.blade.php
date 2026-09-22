<x-app-layout>


    <x-slot name="header">

        <div>

            <div
                class="
                    flex
                    items-center
                    gap-3
                "
            >

                <h1
                    class="
                        text-xl
                        font-semibold
                        text-ink
                    "
                >
                    {{ Auth::user()->isAdministrateur()
                        ? 'Mon profil administrateur'
                        : 'Mon profil'
                    }}
                </h1>


                @if (Auth::user()->isAdministrateur())

                    <span
                        class="
                            rounded-full
                            bg-saffron-soft
                            px-3
                            py-1
                            text-xs
                            font-medium
                            text-saffron
                        "
                    >
                        Administrateur
                    </span>

                @endif

            </div>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                Compte créé le

                {{
                    Auth::user()
                        ->created_at
                        ?->locale('fr')
                        ->translatedFormat(
                            'd F Y'
                        )
                }}
            </p>

        </div>

    </x-slot>



    <div
        class="
            max-w-4xl
            space-y-6
        "
    >


        {{-- Informations --}}
        <section
            class="
                app-card
                p-6
                sm:p-7
            "
        >

            @include(
                'profile.partials.update-profile-information-form'
            )

        </section>



        {{-- Password --}}
        <section
            class="
                app-card
                p-6
                sm:p-7
            "
        >

            @include(
                'profile.partials.update-password-form'
            )

        </section>



        {{-- Suppression seulement User --}}
        @if (Auth::user()->isUtilisateur())

            <section
                class="
                    rounded-[22px]
                    border
                    border-danger/60
                    bg-white/70
                    p-6
                    backdrop-blur-xl
                    sm:p-7
                "
            >

                @include(
                    'profile.partials.delete-user-form'
                )

            </section>

        @endif

    </div>

</x-app-layout>
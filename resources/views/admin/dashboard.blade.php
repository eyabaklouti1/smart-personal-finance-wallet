<x-app-layout>


    <x-slot name="header">

        <div>

            <h1
                class="
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Vue plateforme
            </h1>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                {{ now()
                    ->locale('fr')
                    ->translatedFormat('d F Y')
                }}
            </p>

        </div>

    </x-slot>



    <div class="space-y-6">


        {{-- ===================================================== --}}
{{-- KPI --}}
{{-- ===================================================== --}}

<section
    class="
        grid
        gap-5
        md:grid-cols-3
    "
>


    {{-- UTILISATEURS --}}
    <div
        class="
            app-card
            p-6
        "
    >

        <p
            class="
                text-sm
                text-muted
            "
        >
            Utilisateurs
        </p>


        <p
            class="
                mt-2
                font-display
                text-4xl
                text-ink
            "
        >
            {{ $stats['totalUsers'] }}
        </p>


        <p
            class="
                mt-2
                text-xs
                text-muted
            "
        >
            Comptes utilisateurs enregistrés
        </p>

    </div>



    {{-- TRANSACTIONS --}}
    <div
        class="
            rounded-[22px]
            bg-gradient-to-br
            from-ink
            to-ink-soft
            p-6
            text-white
            shadow-xl
        "
    >

        <p
            class="
                text-sm
                text-[#8FB3B8]
            "
        >
            Transactions enregistrées
        </p>


        <p
            class="
                mt-2
                font-display
                text-4xl
            "
        >
            {{ $stats['transactions'] }}
        </p>


        <p
            class="
                mt-2
                text-xs
                text-[#8FB3B8]
            "
        >
            Toutes les transactions de la plateforme
        </p>

    </div>



    {{-- CATEGORIES --}}
    <div
        class="
            app-card
            p-6
        "
    >

        <p
            class="
                text-sm
                text-muted
            "
        >
            Catégories globales
        </p>


        <p
            class="
                mt-2
                font-display
                text-4xl
                text-primary
            "
        >
            {{ $stats['globalCategories'] }}
        </p>


        <p
            class="
                mt-2
                text-xs
                text-muted
            "
        >
            Catégories disponibles pour les utilisateurs
        </p>

    </div>

</section>


        {{-- ===================================================== --}}
        {{-- USERS + CATEGORIES --}}
        {{-- ===================================================== --}}

        <section
            class="
                grid
                gap-5
                xl:grid-cols-[1.4fr_0.6fr]
            "
        >


            <div
    class="
        app-card
        overflow-hidden
    "
>

    <div class="p-6">

        <h2
            class="
                font-semibold
                text-ink
            "
        >
            Derniers utilisateurs
        </h2>

        <p
            class="
                mt-1
                text-sm
                text-muted
            "
        >
            Les derniers comptes créés sur la plateforme.
        </p>

    </div>


    <div class="overflow-x-auto">

        <table
            class="
                w-full
                text-left
                text-sm
            "
        >

            <thead
                class="
                    border-y
                    border-line/60
                    bg-white/40
                    text-muted
                "
            >

                <tr>

                    <th class="px-6 py-3 font-medium">
                        Utilisateur
                    </th>

                    <th class="px-6 py-3 font-medium">
                        Email
                    </th>

                    <th class="px-6 py-3 font-medium">
                        Inscription
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse ($latestUsers as $user)

                    <tr
                        class="
                            border-b
                            border-line/50
                            last:border-0
                        "
                    >

                        <td
                            class="
                                px-6
                                py-4
                                font-medium
                                text-ink
                            "
                        >
                            {{ $user->prenom }}
                            {{ $user->nom }}
                        </td>


                        <td
                            class="
                                px-6
                                py-4
                                text-muted
                            "
                        >
                            {{ $user->email }}
                        </td>


                        <td
                            class="
                                px-6
                                py-4
                                text-muted
                            "
                        >
                            {{
                                $user
                                    ->created_at
                                    ?->format('d/m/Y')
                            }}
                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="3"
                            class="
                                px-6
                                py-10
                                text-center
                                text-muted
                            "
                        >
                            Aucun utilisateur enregistré.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

            {{-- CATEGORIES GLOBALES --}}
            <div
                class="
                    app-card
                    p-6
                "
            >

                <div
                    class="
                        flex
                        items-center
                        justify-between
                        gap-4
                    "
                >

                    <div>

                        <h2
                            class="
                                font-semibold
                                text-ink
                            "
                        >
                            Catégories globales
                        </h2>

                        <p
                            class="
                                mt-1
                                text-sm
                                text-muted
                            "
                        >
                            {{ $stats['globalCategories'] }}
                            catégories
                        </p>

                    </div>

                </div>



                <div class="mt-5 space-y-2">

                    @forelse (
                        $globalCategories
                        as $categorie
                    )

                        <div
                            class="
                                flex
                                items-center
                                justify-between
                                rounded-xl
                                bg-white/50
                                px-4
                                py-3
                            "
                        >

                            <span
                                class="
                                    text-sm
                                    font-medium
                                    text-ink
                                "
                            >
                                {{ $categorie->nom }}
                            </span>

                        </div>

                    @empty

                        <p class="text-sm text-muted">
                            Aucune catégorie globale.
                        </p>

                    @endforelse

                </div>



                @if (
                    Route::has(
                        'admin.categories.index'
                    )
                )

                    <a
                        href="{{ route(
                            'admin.categories.index'
                        ) }}"
                        class="
                            btn-primary
                            mt-6
                            w-full
                        "
                    >
                        Gérer les catégories
                    </a>

                @endif

            </div>

        </section>

    </div>

</x-app-layout>
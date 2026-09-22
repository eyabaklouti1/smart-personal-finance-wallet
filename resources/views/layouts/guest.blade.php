<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ config('app.name', 'Portefeuille') }}
    </title>


    {{-- Fonts --}}
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap"
        rel="stylesheet"
    >


    {{-- Tailwind + Alpine --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body
    class="
        min-h-screen
        bg-paper
        font-sans
        text-text
        antialiased
    "
>

    {{-- Fond décoratif --}}
    <div
        class="
            pointer-events-none
            fixed
            inset-0
            -z-10
            overflow-hidden
            bg-paper
        "
    >

        <div
            class="
                absolute
                -left-32
                -top-32
                h-[420px]
                w-[420px]
                rounded-full
                bg-ink-soft/20
                blur-[110px]
            "
        ></div>

        <div
            class="
                absolute
                -right-32
                top-10
                h-[400px]
                w-[400px]
                rounded-full
                bg-violet/20
                blur-[120px]
            "
        ></div>

        <div
            class="
                absolute
                bottom-0
                left-1/4
                h-[420px]
                w-[420px]
                rounded-full
                bg-primary/20
                blur-[120px]
            "
        ></div>

        <div
            class="
                absolute
                -bottom-40
                right-0
                h-[400px]
                w-[400px]
                rounded-full
                bg-saffron/15
                blur-[120px]
            "
        ></div>

    </div>



    <main
        class="
            flex
            min-h-screen
            items-center
            justify-center
            px-4
            py-6
            sm:px-6
            lg:px-8
        "
    >

        <div
            class="
                grid
                w-full
                max-w-6xl
                overflow-hidden
                rounded-[30px]
                border
                border-white/70
                bg-white/75
                shadow-2xl
                backdrop-blur-2xl
                lg:grid-cols-2
            "
        >


            {{-- ===================================================== --}}
            {{-- COLONNE GAUCHE --}}
            {{-- ===================================================== --}}

            <aside
                class="
                    relative
                    hidden
                    min-h-[650px]
                    overflow-hidden
                    bg-ink
                    p-10
                    text-white
                    lg:flex
                    lg:flex-col
                    lg:justify-between
                "
            >

                {{-- Décor --}}
                <div
                    class="
                        pointer-events-none
                        absolute
                        -left-32
                        -top-32
                        h-[350px]
                        w-[350px]
                        rounded-full
                        bg-ink-soft/50
                        blur-[110px]
                    "
                ></div>

                <div
                    class="
                        pointer-events-none
                        absolute
                        -bottom-36
                        -right-20
                        h-[320px]
                        w-[320px]
                        rounded-full
                        bg-primary/20
                        blur-[100px]
                    "
                ></div>



                {{-- Logo + slogan --}}
                <div class="relative">

                    <a
                        href="{{ route('home') }}"
                        class="
                            inline-flex
                            items-center
                            gap-3
                        "
                    >

                        <img
                            src="{{ asset('images/wallet-logo.png') }}"
                            alt="Portefeuille"
                            class="
                                h-12
                                w-12
                                rounded-2xl
                                object-cover
                                shadow-lg
                            "
                        >

                        <div>

                            <p
                                class="
                                    text-lg
                                    font-semibold
                                    text-white
                                "
                            >
                                Portefeuille
                            </p>

                            <p
                                class="
                                    text-sm
                                    text-[#8FB3B8]
                                "
                            >
                                Finance personnelle
                            </p>

                        </div>

                    </a>



                    <h1
                        class="
                            mt-14
                            max-w-sm
                            font-display
                            text-5xl
                            leading-[1.05]
                            text-white
                        "
                    >
                        Sais où part
                        <br>
                        ton argent,
                        <br>
                        chaque dinar.
                    </h1>


                    <p
                        class="
                            mt-6
                            max-w-md
                            text-sm
                            leading-7
                            text-[#8FB3B8]
                        "
                    >
                        Une façon simple d'organiser tes finances
                        et de garder une vue claire de ton argent.
                    </p>

                </div>



                {{-- Étapes --}}
                <div
                    class="
                        relative
                        space-y-6
                    "
                >


                    {{-- 1 --}}
                    <div
                        class="
                            flex
                            items-start
                            gap-4
                        "
                    >

                        <span
                            class="
                                flex
                                h-10
                                w-10
                                shrink-0
                                items-center
                                justify-center
                                rounded-full
                                bg-ink-soft
                                text-sm
                                font-semibold
                                text-white
                                shadow-lg
                            "
                        >
                            1
                        </span>

                        <div>

                            <p
                                class="
                                    font-semibold
                                    text-white
                                "
                            >
                                Saisis tes opérations
                            </p>

                            <p
                                class="
                                    mt-1
                                    text-sm
                                    text-[#B9D2D6]
                                "
                            >
                                Ajoute simplement tes revenus
                                et tes dépenses.
                            </p>

                        </div>

                    </div>



                    {{-- 2 --}}
                    <div
                        class="
                            flex
                            items-start
                            gap-4
                        "
                    >

                        <span
                            class="
                                flex
                                h-10
                                w-10
                                shrink-0
                                items-center
                                justify-center
                                rounded-full
                                bg-ink-soft
                                text-sm
                                font-semibold
                                text-white
                                shadow-lg
                            "
                        >
                            2
                        </span>

                        <div>

                            <p
                                class="
                                    font-semibold
                                    text-white
                                "
                            >
                                Organise tes finances
                            </p>

                            <p
                                class="
                                    mt-1
                                    text-sm
                                    text-[#B9D2D6]
                                "
                            >
                                Utilise les catégories adaptées
                                à tes habitudes.
                            </p>

                        </div>

                    </div>



                    {{-- 3 --}}
                    <div
                        class="
                            flex
                            items-start
                            gap-4
                        "
                    >

                        <span
                            class="
                                flex
                                h-10
                                w-10
                                shrink-0
                                items-center
                                justify-center
                                rounded-full
                                bg-ink-soft
                                text-sm
                                font-semibold
                                text-white
                                shadow-lg
                            "
                        >
                            3
                        </span>

                        <div>

                            <p
                                class="
                                    font-semibold
                                    text-white
                                "
                            >
                                Garde une vue claire
                            </p>

                            <p
                                class="
                                    mt-1
                                    text-sm
                                    text-[#B9D2D6]
                                "
                            >
                                Suis ton solde, tes revenus
                                et tes dépenses.
                            </p>

                        </div>

                    </div>

                </div>

            </aside>



            {{-- ===================================================== --}}
            {{-- COLONNE DROITE --}}
            {{-- ===================================================== --}}

            <section
                class="
                    flex
                    min-h-[650px]
                    items-center
                    justify-center
                    bg-white/80
                    px-6
                    py-12
                    backdrop-blur-xl
                    sm:px-10
                    lg:px-14
                "
            >

                <div
                    class="
                        w-full
                        max-w-md
                    "
                >

                    {{-- Petit logo mobile --}}
                    <a
                        href="{{ route('home') }}"
                        class="
                            mb-10
                            flex
                            items-center
                            gap-3
                            lg:hidden
                        "
                    >

                        <img
                            src="{{ asset('images/wallet-logo.png') }}"
                            alt="Portefeuille"
                            class="
                                h-11
                                w-11
                                rounded-xl
                                object-cover
                            "
                        >

                        <div>

                            <p
                                class="
                                    font-semibold
                                    text-ink
                                "
                            >
                                Portefeuille
                            </p>

                            <p
                                class="
                                    text-xs
                                    text-muted
                                "
                            >
                                Finance personnelle
                            </p>

                        </div>

                    </a>


                    {{ $slot }}

                </div>

            </section>

        </div>

    </main>

</body>

</html>
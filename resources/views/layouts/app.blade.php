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


    {{-- ====================================================== --}}
    {{-- FOND --}}
    {{-- ====================================================== --}}

    <div
        class="
            pointer-events-none
            fixed
            inset-0
            -z-10
            overflow-hidden
        "
    >

        <div
            class="
                absolute
                -left-32
                -top-32
                h-[430px]
                w-[430px]
                rounded-full
                bg-ink-soft/20
                blur-[120px]
            "
        ></div>


        <div
            class="
                absolute
                -right-32
                top-10
                h-[430px]
                w-[430px]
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
                h-[430px]
                w-[430px]
                rounded-full
                bg-primary/20
                blur-[120px]
            "
        ></div>


        <div
            class="
                absolute
                -bottom-32
                right-0
                h-[400px]
                w-[400px]
                rounded-full
                bg-saffron/15
                blur-[120px]
            "
        ></div>

    </div>



    {{-- ====================================================== --}}
    {{-- APPLICATION --}}
    {{-- ====================================================== --}}

    <div
        class="
            mx-auto
            min-h-screen
            max-w-[1500px]
            lg:p-4
        "
    >

        <div
            class="
                min-h-[calc(100vh-2rem)]
                overflow-hidden
                border
                border-white/70
                bg-white/50
                shadow-2xl
                backdrop-blur-xl
                lg:grid
                lg:grid-cols-[270px_minmax(0,1fr)]
                lg:rounded-[30px]
            "
        >


            {{-- Navigation role-aware --}}
            @include('layouts.navigation')



            {{-- Contenu --}}
            <div
                class="
                    min-w-0
                    bg-white/35
                "
            >

                {{-- Header page --}}
                @isset($header)

                    <header
                        class="
                            border-b
                            border-white/70
                            bg-white/60
                            px-5
                            py-5
                            backdrop-blur-xl
                            sm:px-7
                        "
                    >

                        {{ $header }}

                    </header>

                @endisset



                {{-- Page --}}
                <main
                    class="
                        p-5
                        sm:p-7
                    "
                >

                    {{ $slot }}

                </main>

            </div>

        </div>

    </div>
    @stack('scripts')


</body>

</html>
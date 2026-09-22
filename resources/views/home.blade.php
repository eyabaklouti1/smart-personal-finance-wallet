@extends('layouts.home')


@section('content')

<div
    class="
        relative
        min-h-screen
        overflow-hidden
    "
>

    {{-- ========================================================= --}}
    {{-- FOND DÉCORATIF GLOBAL --}}
    {{-- ========================================================= --}}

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
                top-20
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

    </div>



    {{-- ========================================================= --}}
    {{-- NAVBAR --}}
    {{-- ========================================================= --}}

    <header
        x-data="{ open: false }"
        class="
            sticky
            top-0
            z-50
            border-b
            border-white/60
            bg-paper/80
            backdrop-blur-2xl
        "
    >

        <div
            class="
                mx-auto
                flex
                min-h-[76px]
                max-w-7xl
                items-center
                justify-between
                gap-4
                px-5
                sm:px-6
                lg:px-8
            "
        >

            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                class="
                    flex
                    items-center
                    gap-3
                "
            >

                <img
                    src="{{ asset('images/wallet-logo.png') }}"
                    alt="Logo Portefeuille"
                    class="
                        h-11
                        w-11
                        rounded-xl
                        object-cover
                        shadow-sm
                    "
                >

                <div>

                    <p
                        class="
                            text-sm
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


            {{-- Navigation desktop --}}
            <nav
                class="
                    hidden
                    items-center
                    gap-8
                    text-sm
                    text-muted
                    md:flex
                "
            >

                <a
                    href="#fonctionnalites"
                    class="
                        transition
                        hover:text-ink
                    "
                >
                    Fonctionnalités
                </a>

                <a
                    href="#fonctionnement"
                    class="
                        transition
                        hover:text-ink
                    "
                >
                    Comment ça marche
                </a>

                <a
                    href="#assistant"
                    class="
                        transition
                        hover:text-ink
                    "
                >
                    Assistant
                </a>

            </nav>


            {{-- Actions desktop --}}
            <div
                class="
                    hidden
                    items-center
                    gap-3
                    md:flex
                "
            >

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="btn-glass"
                    >
                        Connexion
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn-primary"
                    >
                        Créer un compte
                    </a>

                @else

                    @if (Auth::user()->isUtilisateur())

                        <a
                            href="{{ route('transactions.index') }}"
                            class="btn-glass"
                        >
                            Mes transactions
                        </a>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn-primary"
                        >
                            Mon espace
                        </a>

                    @else

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="btn-primary"
                        >
                            Administration
                        </a>

                    @endif

                @endguest

            </div>


            {{-- Bouton mobile --}}
            <button
                type="button"
                @click="open = !open"
                class="
                    flex
                    h-11
                    w-11
                    items-center
                    justify-center
                    rounded-full
                    border
                    border-white/70
                    bg-white/60
                    text-ink
                    shadow-sm
                    backdrop-blur-xl
                    md:hidden
                "
            >

                <svg
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />

                </svg>

            </button>

        </div>


        {{-- Navigation mobile --}}
        <div
            x-show="open"
            x-transition
            class="
                border-t
                border-white/60
                bg-white/80
                px-5
                py-5
                backdrop-blur-2xl
                md:hidden
            "
        >

            <div
                class="
                    flex
                    flex-col
                    gap-4
                "
            >

                <a href="#fonctionnalites">
                    Fonctionnalités
                </a>

                <a href="#fonctionnement">
                    Comment ça marche
                </a>

                <a href="#assistant">
                    Assistant
                </a>


                @guest

                    <a
                        href="{{ route('login') }}"
                        class="btn-glass"
                    >
                        Connexion
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn-primary"
                    >
                        Créer un compte
                    </a>

                @else

                    @if (Auth::user()->isUtilisateur())

                        <a
                            href="{{ route('transactions.index') }}"
                            class="btn-glass"
                        >
                            Mes transactions
                        </a>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn-primary"
                        >
                            Mon espace
                        </a>

                    @else

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="btn-primary"
                        >
                            Administration
                        </a>

                    @endif

                @endguest

            </div>

        </div>

    </header>



    {{-- ========================================================= --}}
    {{-- HERO BLEU NUIT --}}
    {{-- ========================================================= --}}

    <main>

        <section
            class="
                relative
                overflow-hidden
                bg-ink
                text-white
            "
        >

            {{-- Décoration discrète du Hero --}}
            <div
                class="
                    pointer-events-none
                    absolute
                    -left-40
                    -top-40
                    h-[500px]
                    w-[500px]
                    rounded-full
                    bg-ink-soft/50
                    blur-[130px]
                "
            ></div>

            <div
                class="
                    pointer-events-none
                    absolute
                    -right-32
                    bottom-0
                    h-[430px]
                    w-[430px]
                    rounded-full
                    bg-primary/20
                    blur-[130px]
                "
            ></div>


            <div
                class="
                    relative
                    mx-auto
                    grid
                    max-w-7xl
                    items-center
                    gap-14
                    px-5
                    py-20
                    sm:px-6
                    lg:grid-cols-2
                    lg:px-8
                    lg:py-28
                "
            >


                {{-- =============================== --}}
                {{-- PARTIE GAUCHE --}}
                {{-- =============================== --}}

                <div>

                    <span
                        class="
                            inline-flex
                            items-center
                            rounded-full
                            bg-primary-soft
                            px-4
                            py-2
                            text-sm
                            font-medium
                            text-primary
                        "
                    >
                        Finance personnelle, simplement
                    </span>


                    <h1
                        class="
                            mt-7
                            max-w-xl
                            font-display
                            text-5xl
                            leading-[1.02]
                            text-white
                            sm:text-6xl
                            lg:text-7xl
                        "
                    >
                        Chaque dinar
                        <br>
                        a une destination.
                    </h1>


                    <p
                        class="
                            mt-6
                            max-w-xl
                            text-lg
                            leading-8
                            text-[#B9D2D6]
                        "
                    >
                        Enregistre tes revenus et tes dépenses,
                        organise-les avec tes catégories et garde
                        une vision claire de ton argent.
                    </p>


                    <div
                        class="
                            mt-8
                            flex
                            flex-wrap
                            gap-3
                        "
                    >

                        @guest

                            <a
                                href="{{ route('register') }}"
                                class="btn-primary"
                            >
                                Créer mon compte
                            </a>

                            <a
                                href="{{ route('login') }}"
                                class="btn-glass-dark"
                            >
                                J'ai déjà un compte
                            </a>

                        @else

                            @if (Auth::user()->isUtilisateur())

                                <a
                                    href="{{ route('transactions.create') }}"
                                    class="btn-primary"
                                >
                                    Ajouter une transaction
                                </a>

                                <a
                                    href="{{ route('transactions.index') }}"
                                    class="btn-glass-dark"
                                >
                                    Voir mes transactions
                                </a>

                            @else

                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="btn-primary"
                                >
                                    Accéder à l'administration
                                </a>

                            @endif

                        @endguest

                    </div>

                </div>



                {{-- =============================== --}}
                {{-- PARTIE DROITE DYNAMIQUE --}}
                {{-- =============================== --}}

                <div>


                    {{-- ================================================= --}}
                    {{-- VISITEUR --}}
                    {{-- ================================================= --}}

                    @guest

                        <div
                            class="
                                glass-card
                                rounded-[30px]
                                p-6
                                text-text
                                sm:p-8
                            "
                        >

                            <div
                                class="
                                    mx-auto
                                    mb-7
                                    max-w-[220px]
                                    overflow-hidden
                                    rounded-[28px]
                                    shadow-2xl
                                "
                            >

                                <img
                                    src="{{ asset('images/wallet-logo.png') }}"
                                    alt="Portefeuille financier"
                                    class="
                                        block
                                        h-auto
                                        w-full
                                        object-cover
                                    "
                                >

                            </div>


                            <p
                                class="
                                    text-sm
                                    font-semibold
                                    text-primary
                                "
                            >
                                Commence simplement
                            </p>


                            <h2
                                class="
                                    mt-2
                                    font-display
                                    text-3xl
                                    text-ink
                                "
                            >
                                Une vue claire de ton argent.
                            </h2>


                            <div
                                class="
                                    mt-7
                                    space-y-5
                                "
                            >


                                {{-- Étape 1 --}}
                                <div
                                    class="
                                        flex
                                        items-start
                                        gap-4
                                    "
                                >

                                    <span
                                        class="
                                            font-display
                                            text-2xl
                                            text-primary
                                        "
                                    >
                                        01
                                    </span>

                                    <div>

                                        <p
                                            class="
                                                font-semibold
                                                text-ink
                                            "
                                        >
                                            Crée ton compte
                                        </p>

                                        <p
                                            class="
                                                mt-1
                                                text-sm
                                                text-muted
                                            "
                                        >
                                            Quelques informations suffisent
                                            pour commencer.
                                        </p>

                                    </div>

                                </div>


                                {{-- Étape 2 --}}
                                <div
                                    class="
                                        flex
                                        items-start
                                        gap-4
                                    "
                                >

                                    <span
                                        class="
                                            font-display
                                            text-2xl
                                            text-primary
                                        "
                                    >
                                        02
                                    </span>

                                    <div>

                                        <p
                                            class="
                                                font-semibold
                                                text-ink
                                            "
                                        >
                                            Ajoute tes opérations
                                        </p>

                                        <p
                                            class="
                                                mt-1
                                                text-sm
                                                text-muted
                                            "
                                        >
                                            Revenus et dépenses restent
                                            organisés par catégorie.
                                        </p>

                                    </div>

                                </div>


                                {{-- Étape 3 --}}
                                <div
                                    class="
                                        flex
                                        items-start
                                        gap-4
                                    "
                                >

                                    <span
                                        class="
                                            font-display
                                            text-2xl
                                            text-primary
                                        "
                                    >
                                        03
                                    </span>

                                    <div>

                                        <p
                                            class="
                                                font-semibold
                                                text-ink
                                            "
                                        >
                                            Garde le contrôle
                                        </p>

                                        <p
                                            class="
                                                mt-1
                                                text-sm
                                                text-muted
                                            "
                                        >
                                            Retrouve rapidement ton solde,
                                            tes revenus et tes dépenses.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>



                    {{-- ================================================= --}}
                    {{-- UTILISATEUR CONNECTÉ --}}
                    {{-- ================================================= --}}

                    @else

                        @if (
                            Auth::user()->isUtilisateur()
                            && $overview
                        )

                            <div
                                class="
                                    rounded-[30px]
                                    border
                                    border-white/15
                                    bg-gradient-to-br
                                    from-[#16345d]
                                    to-ink-soft
                                    p-6
                                    text-white
                                    shadow-2xl
                                    sm:p-8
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

                                    <p
                                        class="
                                            text-sm
                                            text-[#B9D2D6]
                                        "
                                    >
                                        Vue d'ensemble
                                    </p>

                                    <p
                                        class="
                                            text-sm
                                            text-[#8FB3B8]
                                        "
                                    >
                                        {{ $overview['mois'] }}
                                    </p>

                                </div>


                                <div class="mt-8">

                                    <p
                                        class="
                                            text-sm
                                            text-[#8FB3B8]
                                        "
                                    >
                                        Solde disponible
                                    </p>

                                    <p
                                        class="
                                            mt-2
                                            font-display
                                            text-5xl
                                            leading-none
                                            text-white
                                        "
                                    >
                                        {{ number_format(
                                            $overview['solde'],
                                            2,
                                            ',',
                                            ' '
                                        ) }}

                                        <span
                                            class="
                                                text-xl
                                                text-[#8FB3B8]
                                            "
                                        >
                                            DT
                                        </span>
                                    </p>

                                </div>


                                <div
                                    class="
                                        mt-8
                                        grid
                                        gap-4
                                        sm:grid-cols-2
                                    "
                                >


                                    {{-- Revenus --}}
                                    <div
                                        class="
                                            rounded-2xl
                                            border
                                            border-white/60
                                            bg-white/90
                                            p-5
                                            text-text
                                            shadow-sm
                                            backdrop-blur-xl
                                        "
                                    >

                                        <p
                                            class="
                                                text-sm
                                                text-muted
                                            "
                                        >
                                            Revenus du mois
                                        </p>

                                        <p
                                            class="
                                                mt-2
                                                font-display
                                                text-3xl
                                                text-primary
                                            "
                                        >
                                            +
                                            {{ number_format(
                                                $overview['revenus'],
                                                2,
                                                ',',
                                                ' '
                                            ) }}

                                            <span class="text-base">
                                                DT
                                            </span>

                                        </p>

                                    </div>


                                    {{-- Dépenses --}}
                                    <div
                                        class="
                                            rounded-2xl
                                            border
                                            border-white/60
                                            bg-white/90
                                            p-5
                                            text-text
                                            shadow-sm
                                            backdrop-blur-xl
                                        "
                                    >

                                        <p
                                            class="
                                                text-sm
                                                text-muted
                                            "
                                        >
                                            Dépenses du mois
                                        </p>

                                        <p
                                            class="
                                                mt-2
                                                font-display
                                                text-3xl
                                                text-danger
                                            "
                                        >
                                            -
                                            {{ number_format(
                                                $overview['depenses'],
                                                2,
                                                ',',
                                                ' '
                                            ) }}

                                            <span class="text-base">
                                                DT
                                            </span>

                                        </p>

                                    </div>

                                </div>


                                <div
                                    class="
                                        mt-6
                                        flex
                                        justify-end
                                    "
                                >

                                    <a
                                        href="{{ route('transactions.index') }}"
                                        class="
                                            text-sm
                                            font-medium
                                            text-[#DCEAEC]
                                            transition
                                            hover:text-white
                                        "
                                    >
                                        Voir mes transactions →
                                    </a>

                                </div>

                            </div>



                        {{-- ================================================= --}}
                        {{-- ADMIN --}}
                        {{-- ================================================= --}}

                        @else

                            <div
                                class="
                                    glass-card
                                    rounded-[30px]
                                    p-8
                                    text-text
                                "
                            >

                                <span
                                    class="
                                        inline-flex
                                        rounded-full
                                        bg-violet-soft
                                        px-4
                                        py-2
                                        text-sm
                                        font-medium
                                        text-violet
                                    "
                                >
                                    Administration
                                </span>


                                <h2
                                    class="
                                        mt-5
                                        font-display
                                        text-4xl
                                        text-ink
                                    "
                                >
                                    Gérez la plateforme.
                                </h2>


                                <p
                                    class="
                                        mt-4
                                        leading-7
                                        text-muted
                                    "
                                >
                                    Accédez à l'espace administrateur
                                    pour gérer les catégories globales
                                    et les fonctionnalités
                                    d'administration.
                                </p>


                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="
                                        btn-primary
                                        mt-7
                                    "
                                >
                                    Accéder à l'administration
                                </a>

                            </div>

                        @endif

                    @endguest

                </div>

            </div>

        </section>



        {{-- ========================================================= --}}
        {{-- FONCTIONNALITÉS --}}
        {{-- ========================================================= --}}

        <section
            id="fonctionnalites"
            class="
                border-t
                border-line/70
                py-20
            "
        >

            <div
                class="
                    mx-auto
                    max-w-7xl
                    px-5
                    sm:px-6
                    lg:px-8
                "
            >

                <div class="max-w-2xl">

                    <h2
                        class="
                            font-display
                            text-4xl
                            text-ink
                        "
                    >
                        Tout ce qu'il faut pour mieux
                        comprendre ton argent.
                    </h2>

                    <p
                        class="
                            mt-4
                            leading-7
                            text-muted
                        "
                    >
                        Enregistre tes opérations,
                        organise ton budget et garde
                        une vue claire de tes finances.
                    </p>

                </div>


                <div
                    class="
                        mt-10
                        grid
                        gap-5
                        md:grid-cols-2
                        lg:grid-cols-3
                    "
                >


                    {{-- Transactions --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-primary-soft
                                text-xl
                                text-primary
                            "
                        >
                            ↕
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Revenus et dépenses
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Ajoute, modifie et retrouve
                            toutes tes transactions.
                        </p>

                    </article>


                    {{-- Catégories --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-primary-soft
                                text-xl
                                text-primary
                            "
                        >
                            ◈
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Catégories personnalisées
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Utilise les catégories globales
                            ou crée celles qui correspondent
                            à tes besoins.
                        </p>

                    </article>


                    {{-- Historique --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-primary-soft
                                text-xl
                                text-primary
                            "
                        >
                            ◎
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Historique clair
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Filtre tes opérations par type,
                            catégorie ou date.
                        </p>

                    </article>


                    {{-- Budgets --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-primary-soft
                                text-xl
                                text-primary
                            "
                        >
                            ▤
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Budgets
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Fixe des limites et suis progressivement
                            leur utilisation.
                        </p>

                    </article>


                    {{-- Objectifs --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-primary-soft
                                text-xl
                                text-primary
                            "
                        >
                            ◇
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Objectifs d'épargne
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Définis ce que tu veux financer
                            et suis ta progression.
                        </p>

                    </article>


                    {{-- Chatbot --}}
                    <article
                        class="
                            glass-card
                            rounded-[24px]
                            p-7
                        "
                    >

                        <div
                            class="
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                                bg-violet-soft
                                text-xl
                                text-violet
                            "
                        >
                            ✦
                        </div>

                        <h3
                            class="
                                mt-5
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Assistant financier
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Pose des questions sur tes données
                            financières depuis le chatbot.
                        </p>

                    </article>

                </div>

            </div>

        </section>



        {{-- ========================================================= --}}
        {{-- COMMENT ÇA MARCHE --}}
        {{-- ========================================================= --}}

        <section
            id="fonctionnement"
            class="
                border-t
                border-line/70
                py-20
            "
        >

            <div
                class="
                    mx-auto
                    max-w-7xl
                    px-5
                    sm:px-6
                    lg:px-8
                "
            >

                <h2
                    class="
                        font-display
                        text-4xl
                        text-ink
                    "
                >
                    Comment ça marche ?
                </h2>


                <div
                    class="
                        glass-card
                        mt-10
                        grid
                        overflow-hidden
                        rounded-[26px]
                        md:grid-cols-3
                    "
                >


                    <div
                        class="
                            border-b
                            border-white/70
                            p-8
                            md:border-b-0
                            md:border-r
                        "
                    >

                        <p
                            class="
                                font-display
                                text-4xl
                                text-primary
                            "
                        >
                            01
                        </p>

                        <h3
                            class="
                                mt-4
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Crée ton compte
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Inscris-toi et complète
                            tes informations financières.
                        </p>

                    </div>


                    <div
                        class="
                            border-b
                            border-white/70
                            p-8
                            md:border-b-0
                            md:border-r
                        "
                    >

                        <p
                            class="
                                font-display
                                text-4xl
                                text-primary
                            "
                        >
                            02
                        </p>

                        <h3
                            class="
                                mt-4
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Ajoute tes opérations
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Enregistre simplement
                            tes revenus et dépenses.
                        </p>

                    </div>


                    <div class="p-8">

                        <p
                            class="
                                font-display
                                text-4xl
                                text-primary
                            "
                        >
                            03
                        </p>

                        <h3
                            class="
                                mt-4
                                text-lg
                                font-semibold
                                text-ink
                            "
                        >
                            Analyse ton argent
                        </h3>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-muted
                            "
                        >
                            Consulte ton solde,
                            tes revenus et tes dépenses.
                        </p>

                    </div>

                </div>

            </div>

        </section>



        {{-- ========================================================= --}}
        {{-- ASSISTANT --}}
        {{-- ========================================================= --}}

        <section
            id="assistant"
            class="
                border-t
                border-line/70
                py-20
            "
        >

            <div
                class="
                    mx-auto
                    grid
                    max-w-7xl
                    items-center
                    gap-12
                    px-5
                    sm:px-6
                    lg:grid-cols-2
                    lg:px-8
                "
            >


                <div>

                    <span
                        class="
                            inline-flex
                            rounded-full
                            bg-violet-soft
                            px-4
                            py-2
                            text-sm
                            font-medium
                            text-violet
                        "
                    >
                        Fonctionnalité avancée
                    </span>


                    <h2
                        class="
                            mt-5
                            font-display
                            text-4xl
                            text-ink
                        "
                    >
                        Demande,
                        au lieu de chercher.
                    </h2>


                    <p
                        class="
                            mt-4
                            max-w-xl
                            leading-7
                            text-muted
                        "
                    >
                        L'assistant financier pourra répondre
                        à des questions à partir des données
                        disponibles dans ton portefeuille.
                    </p>

                </div>



                <div
                    class="
                        glass-card
                        space-y-4
                        rounded-[26px]
                        p-7
                    "
                >

                    <div
                        class="
                            ml-auto
                            max-w-[85%]
                            rounded-2xl
                            rounded-br-md
                            bg-ink
                            px-5
                            py-4
                            text-sm
                            text-white
                            shadow-lg
                        "
                    >
                        Combien ai-je dépensé ce mois-ci ?
                    </div>


                    <div
                        class="
                            max-w-[85%]
                            rounded-2xl
                            rounded-bl-md
                            bg-violet-soft
                            px-5
                            py-4
                            text-sm
                            text-text
                        "
                    >
                        Je pourrai analyser tes transactions
                        et te répondre avec tes propres données.
                    </div>

                </div>

            </div>

        </section>



        {{-- ========================================================= --}}
        {{-- CTA --}}
        {{-- ========================================================= --}}

        <section
            class="
                px-5
                py-20
                sm:px-6
                lg:px-8
            "
        >

            <div
                class="
                    mx-auto
                    max-w-7xl
                    rounded-[32px]
                    bg-gradient-to-br
                    from-ink
                    to-ink-soft
                    px-6
                    py-14
                    text-center
                    text-white
                    shadow-2xl
                    sm:px-10
                "
            >

                <h2
                    class="
                        font-display
                        text-4xl
                    "
                >
                    Commence par suivre ton argent.
                </h2>


                <p
                    class="
                        mx-auto
                        mt-4
                        max-w-xl
                        leading-7
                        text-[#B9D2D6]
                    "
                >
                    Quelques opérations suffisent
                    pour obtenir une première vue
                    claire de tes finances.
                </p>


                <div
                    class="
                        mt-7
                        flex
                        flex-wrap
                        justify-center
                        gap-3
                    "
                >

                    @guest

                        <a
                            href="{{ route('register') }}"
                            class="btn-primary"
                        >
                            Créer mon compte
                        </a>

                        <a
                            href="{{ route('login') }}"
                            class="btn-glass-dark"
                        >
                            J'ai déjà un compte
                        </a>

                    @else

                        @if (Auth::user()->isUtilisateur())

                            <a
                                href="{{ route('transactions.index') }}"
                                class="btn-primary"
                            >
                                Voir mes transactions
                            </a>

                        @else

                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="btn-primary"
                            >
                                Administration
                            </a>

                        @endif

                    @endguest

                </div>

            </div>

        </section>

    </main>



    {{-- ========================================================= --}}
    {{-- FOOTER CENTRÉ --}}
    {{-- ========================================================= --}}

    <footer
        class="
            border-t
            border-line/70
            py-12
        "
    >

        <div
            class="
                mx-auto
                flex
                max-w-7xl
                flex-col
                items-center
                justify-center
                px-5
                text-center
                sm:px-6
                lg:px-8
            "
        >

            <p
                class="
                    text-base
                    font-semibold
                    text-ink
                "
            >
                Portefeuille
            </p>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                Finance personnelle
            </p>


            <p
                class="
                    mt-5
                    text-sm
                    text-muted
                "
            >
                © {{ date('Y') }}
                Portefeuille Financier Personnel
            </p>

        </div>

    </footer>

</div>

@endsection
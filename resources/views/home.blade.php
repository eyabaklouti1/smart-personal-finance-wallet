<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Smart Personal Finance Wallet</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f7f9fc;
            color: #1f2937;
        }

        a {
            text-decoration: none;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 1200px;
            margin: auto;
            min-height: 72px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;

            font-size: 21px;
            font-weight: 700;
            color: #2563eb;
        }

        .logo-icon {
            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #2563eb;
            color: white;

            border-radius: 12px;
            font-size: 20px;
            font-weight: bold;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-user {
            font-size: 14px;
            color: #6b7280;
            margin-right: 8px;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 11px 20px;

            border-radius: 9px;
            border: none;

            font-size: 14px;
            font-weight: 600;

            cursor: pointer;

            transition: all 0.2s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-outline {
            background: white;
            color: #2563eb;

            border: 1px solid #2563eb;
        }

        .btn-outline:hover {
            background: #eff6ff;
        }

        .btn-admin {
            background: #111827;
            color: white;
        }

        .btn-admin:hover {
            background: #374151;
        }

        .btn-danger {
            background: transparent;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .btn-danger:hover {
            background: #fef2f2;
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            min-height: 610px;

            display: flex;
            align-items: center;

            background:
                linear-gradient(
                    135deg,
                    #ffffff 0%,
                    #eff6ff 55%,
                    #dbeafe 100%
                );

            overflow: hidden;
        }

        .hero-container {
            max-width: 1200px;
            width: 100%;

            margin: auto;
            padding: 80px 30px;

            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 70px;
        }

        .hero-badge {
            display: inline-block;

            padding: 8px 14px;

            background: #dbeafe;
            color: #1d4ed8;

            border-radius: 30px;

            font-size: 13px;
            font-weight: 700;

            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.12;
            color: #111827;

            margin-bottom: 24px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero-description {
            max-width: 620px;

            font-size: 18px;
            line-height: 1.7;

            color: #6b7280;
        }

        .hero-buttons {
            margin-top: 35px;

            display: flex;
            align-items: center;
            gap: 15px;

            flex-wrap: wrap;
        }

        .hero-buttons .btn {
            padding: 14px 26px;
            font-size: 15px;
        }

        /* =========================
           FAKE DASHBOARD CARD
        ========================= */

        .finance-preview {
            background: white;

            border-radius: 24px;

            padding: 28px;

            box-shadow:
                0 25px 60px rgba(37, 99, 235, 0.14);

            border: 1px solid #e5e7eb;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 25px;
        }

        .preview-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
        }

        .preview-month {
            font-size: 13px;
            color: #6b7280;
        }

        .balance-card {
            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );

            color: white;

            padding: 24px;

            border-radius: 18px;

            margin-bottom: 18px;
        }

        .balance-label {
            font-size: 13px;
            opacity: 0.85;
        }

        .balance-value {
            font-size: 32px;
            font-weight: bold;

            margin-top: 8px;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .mini-card {
            padding: 18px;

            border-radius: 15px;

            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .mini-label {
            font-size: 12px;
            color: #6b7280;

            margin-bottom: 7px;
        }

        .mini-value {
            font-size: 21px;
            font-weight: bold;
            color: #111827;
        }

        .income {
            color: #16a34a;
        }

        .expense {
            color: #dc2626;
        }

        /* =========================
           FEATURES
        ========================= */

        .features {
            background: white;
            padding: 90px 30px;
        }

        .section-container {
            max-width: 1200px;
            margin: auto;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 55px;
        }

        .section-header h2 {
            font-size: 36px;
            color: #111827;

            margin-bottom: 15px;
        }

        .section-header p {
            color: #6b7280;

            font-size: 17px;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);

            gap: 25px;
        }

        .feature-card {
            padding: 30px;

            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 18px;

            transition: all 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);

            border-color: #bfdbfe;

            box-shadow:
                0 15px 35px rgba(37, 99, 235, 0.08);
        }

        .feature-icon {
            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #eff6ff;
            color: #2563eb;

            border-radius: 14px;

            font-size: 24px;

            margin-bottom: 22px;
        }

        .feature-card h3 {
            font-size: 19px;

            margin-bottom: 12px;

            color: #111827;
        }

        .feature-card p {
            color: #6b7280;
            line-height: 1.6;

            font-size: 14px;
        }

        /* =========================
           CTA
        ========================= */

        .cta {
            padding: 80px 30px;
        }

        .cta-box {
            max-width: 1100px;

            margin: auto;

            background:
                linear-gradient(
                    135deg,
                    #1d4ed8,
                    #2563eb
                );

            color: white;

            border-radius: 25px;

            padding: 55px 40px;

            text-align: center;
        }

        .cta-box h2 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .cta-box p {
            color: #dbeafe;

            font-size: 16px;
            margin-bottom: 30px;
        }

        .cta-box .btn {
            background: white;
            color: #2563eb;

            padding: 14px 28px;
        }

        .cta-box .btn:hover {
            background: #f8fafc;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #111827;
            color: #9ca3af;

            text-align: center;

            padding: 25px;
        }

        footer strong {
            color: white;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .hero-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 42px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .finance-preview {
                max-width: 600px;
            }
        }

        @media (max-width: 650px) {

            .navbar-container {
                flex-direction: column;
                align-items: flex-start;

                padding-top: 15px;
                padding-bottom: 15px;

                gap: 15px;
            }

            .nav-actions {
                flex-wrap: wrap;
            }

            .hero-container {
                padding-top: 55px;
                padding-bottom: 55px;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-description {
                font-size: 16px;
            }

            .preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>


<body>

    {{-- =========================
         NAVIGATION
    ========================== --}}

    <nav class="navbar">

        <div class="navbar-container">

            <a
                href="{{ route('home') }}"
                class="logo"
            >
                <div class="logo-icon">
                    $
                </div>

                <span>
                    Smart Finance
                </span>
            </a>


            <div class="nav-actions">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="btn btn-outline"
                    >
                        Connexion
                    </a>


                    <a
                        href="{{ route('register') }}"
                        class="btn btn-primary"
                    >
                        S'inscrire
                    </a>


                    <a
                        href="{{ route('login', ['espace' => 'admin']) }}"
                        class="btn btn-admin"
                    >
                        Espace Admin
                    </a>

                @endguest


                @auth

                    <span class="nav-user">
                        Bonjour,
                        {{ Auth::user()->prenom }}
                        {{ Auth::user()->nom }}
                    </span>


                    @if(Auth::user()->isAdministrateur())

                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="btn btn-primary"
                        >
                            Tableau de bord
                        </a>

                    @else

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn btn-primary"
                        >
                            Tableau de bord
                        </a>

                    @endif


                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            Déconnexion
                        </button>

                    </form>

                @endauth

            </div>

        </div>

    </nav>


    {{-- =========================
         HERO
    ========================== --}}

    <section class="hero">

        <div class="hero-container">

            {{-- Texte --}}
            <div>

                <span class="hero-badge">
                    Gestion financière intelligente
                </span>


                <h1>
                    Prenez le contrôle de
                    <span>vos finances.</span>
                </h1>


                <p class="hero-description">
                    Smart Personal Finance Wallet vous aide à
                    suivre vos revenus et vos dépenses,
                    organiser vos transactions,
                    gérer vos objectifs d'épargne
                    et mieux comprendre votre situation financière.
                </p>


                @guest

                    <div class="hero-buttons">

                        <a
                            href="{{ route('register') }}"
                            class="btn btn-primary"
                        >
                            Commencer gratuitement
                        </a>


                        <a
                            href="{{ route('login') }}"
                            class="btn btn-outline"
                        >
                            J'ai déjà un compte
                        </a>

                    </div>

                @endguest


                @auth

                    <div class="hero-buttons">

                        @if(Auth::user()->isAdministrateur())

                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="btn btn-primary"
                            >
                                Accéder au dashboard
                            </a>

                        @else

                            <a
                                href="{{ route('dashboard') }}"
                                class="btn btn-primary"
                            >
                                Accéder à mon espace
                            </a>

                        @endif

                    </div>

                @endauth

            </div>


            {{-- Aperçu Dashboard --}}
            <div class="finance-preview">

                <div class="preview-header">

                    <span class="preview-title">
                        Vue d'ensemble
                    </span>

                    <span class="preview-month">
                        Ce mois
                    </span>

                </div>


                <div class="balance-card">

                    <div class="balance-label">
                        Solde disponible
                    </div>

                    <div class="balance-value">
                        2 450,00 €
                    </div>

                </div>


                <div class="preview-grid">

                    <div class="mini-card">

                        <div class="mini-label">
                            Revenus
                        </div>

                        <div class="mini-value income">
                            + 3 200 €
                        </div>

                    </div>


                    <div class="mini-card">

                        <div class="mini-label">
                            Dépenses
                        </div>

                        <div class="mini-value expense">
                            - 750 €
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================
         FEATURES
    ========================== --}}

    <section class="features">

        <div class="section-container">

            <div class="section-header">

                <h2>
                    Tout ce qu'il faut pour gérer vos finances
                </h2>

                <p>
                    Une plateforme simple pour centraliser
                    et suivre votre situation financière.
                </p>

            </div>


            <div class="features-grid">

                {{-- Transactions --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        ↕
                    </div>

                    <h3>
                        Transactions
                    </h3>

                    <p>
                        Enregistrez vos revenus et vos dépenses
                        et consultez facilement l'historique
                        de vos opérations financières.
                    </p>

                </div>


                {{-- Catégories --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        #
                    </div>

                    <h3>
                        Catégories
                    </h3>

                    <p>
                        Organisez vos transactions grâce aux
                        catégories afin de mieux comprendre
                        où va votre argent.
                    </p>

                </div>


                {{-- Épargne --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        ◎
                    </div>

                    <h3>
                        Objectifs d'épargne
                    </h3>

                    <p>
                        Définissez un montant cible,
                        suivez votre progression et atteignez
                        progressivement vos objectifs financiers.
                    </p>

                </div>


                {{-- Dashboard --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        ▦
                    </div>

                    <h3>
                        Tableau de bord
                    </h3>

                    <p>
                        Retrouvez une vue synthétique
                        de votre situation financière
                        depuis votre espace personnel.
                    </p>

                </div>


                {{-- Alertes --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        !
                    </div>

                    <h3>
                        Alertes intelligentes
                    </h3>

                    <p>
                        Soyez informé lorsque votre situation
                        financière nécessite votre attention.
                    </p>

                </div>


                {{-- IA --}}
                <div class="feature-card">

                    <div class="feature-icon">
                        ✦
                    </div>

                    <h3>
                        Assistant financier intelligent
                    </h3>

                    <p>
                        Profitez à terme de recommandations
                        personnalisées pour améliorer
                        votre gestion financière.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================
         CTA
    ========================== --}}

    @guest

        <section class="cta">

            <div class="cta-box">

                <h2>
                    Commencez à mieux gérer votre argent
                </h2>

                <p>
                    Créez votre compte et centralisez
                    simplement vos finances personnelles.
                </p>

                <a
                    href="{{ route('register') }}"
                    class="btn"
                >
                    Créer mon compte
                </a>

            </div>

        </section>

    @endguest


    {{-- =========================
         FOOTER
    ========================== --}}

    <footer>

        <strong>
            Smart Personal Finance Wallet
        </strong>

        <br><br>

        © {{ date('Y') }} — Tous droits réservés

    </footer>

</body>

</html>
<x-app-layout>


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <x-slot name="header">

        <div>

            <h1
                class="
                    text-xl
                    font-semibold
                    text-ink
                "
            >
                Bonjour {{ Auth::user()->prenom }}
            </h1>


            <p
                class="
                    mt-1
                    text-sm
                    text-muted
                "
            >
                {{ ucfirst($overview['mois']) }}
            </p>

        </div>

    </x-slot>



    <div class="space-y-6">


        {{-- ===================================================== --}}
        {{-- PREMIER LANCEMENT --}}
        {{-- ===================================================== --}}

        @if (!$hasTransactions)

            <section
                class="
                    rounded-[24px]
                    border
                    border-white/15
                    bg-gradient-to-br
                    from-ink
                    to-ink-soft
                    p-7
                    text-white
                    shadow-xl
                "
            >

                <h2
                    class="
                        font-display
                        text-3xl
                    "
                >
                    Trois étapes pour démarrer
                </h2>


                <div
                    class="
                        mt-7
                        grid
                        gap-6
                        md:grid-cols-3
                    "
                >


                    <div>

                        <p
                            class="
                                font-display
                                text-3xl
                                text-saffron
                            "
                        >
                            1
                        </p>

                        <p
                            class="
                                mt-2
                                font-semibold
                                text-white
                            "
                        >
                            Ajouter une transaction
                        </p>

                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-[#9FC0C4]
                            "
                        >
                            Note ta première dépense
                            ou ton premier revenu.
                        </p>

                    </div>



                    <div class="opacity-50">

                        <p class="font-display text-3xl">
                            2
                        </p>

                        <p
                            class="
                                mt-2
                                font-semibold
                            "
                        >
                            Créer un budget
                        </p>

                        <p
                            class="
                                mt-2
                                text-sm
                                text-[#9FC0C4]
                            "
                        >
                            Cette étape sera disponible
                            dans le Sprint 3.
                        </p>

                    </div>



                    <div class="opacity-50">

                        <p class="font-display text-3xl">
                            3
                        </p>

                        <p
                            class="
                                mt-2
                                font-semibold
                            "
                        >
                            Définir un objectif
                        </p>

                        <p
                            class="
                                mt-2
                                text-sm
                                text-[#9FC0C4]
                            "
                        >
                            Cette étape sera disponible
                            dans le Sprint 3.
                        </p>

                    </div>

                </div>


                <a
                    href="{{ route('transactions.create') }}"
                    class="
                        btn-primary
                        mt-7
                    "
                >
                    Ajouter ma première transaction
                </a>

            </section>

        @endif



        {{-- ===================================================== --}}
        {{-- KPI --}}
        {{-- ===================================================== --}}

        <section
            class="
                grid
                gap-5
                md:grid-cols-2
                xl:grid-cols-4
            "
        >


            {{-- SOLDE --}}
            <div
                class="
                    rounded-[22px]
                    bg-gradient-to-br
                    from-ink
                    to-ink-soft
                    p-6
                    text-white
                    shadow-xl
                    md:col-span-2
                "
            >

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
                        mt-3
                        font-display
                        text-5xl
                    "
                >
                    {{ number_format(
                        $overview['solde'],
                        3,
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



            {{-- REVENUS --}}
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
                    Revenus du mois
                </p>


                <p
                    class="
                        mt-3
                        font-display
                        text-3xl
                        text-primary
                    "
                >
                    {{ number_format(
                        $overview['revenus'],
                        3,
                        ',',
                        ' '
                    ) }}
                </p>

                <p class="mt-1 text-xs text-muted">
                    DT
                </p>

            </div>



            {{-- DÉPENSES --}}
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
                    Dépenses du mois
                </p>


                <p
                    class="
                        mt-3
                        font-display
                        text-3xl
                        text-danger
                    "
                >
                    {{ number_format(
                        $overview['depenses'],
                        3,
                        ',',
                        ' '
                    ) }}
                </p>

                <p class="mt-1 text-xs text-muted">
                    DT
                </p>

            </div>

        </section>



        {{-- ===================================================== --}}
        {{-- DERNIÈRES TRANSACTIONS --}}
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
                            Dernières transactions
                        </h2>

                        <p
                            class="
                                mt-1
                                text-sm
                                text-muted
                            "
                        >
                            Tes dernières opérations enregistrées.
                        </p>

                    </div>


                    <a
                        href="{{ route('transactions.index') }}"
                        class="
                            text-sm
                            font-medium
                            text-primary
                            hover:underline
                        "
                    >
                        Tout voir
                    </a>

                </div>



                
                @forelse ($latestTransactions as $transaction)

                    @php

                        $typeValue =
                            $transaction->type instanceof \BackedEnum
                                ? $transaction->type->value
                                : $transaction->type;

                        $isRevenu =
                            $typeValue === \App\Enums\TypeTransaction::REVENU->value;

                        // Détecter les transactions automatiques d'épargne
                        $origine =
                            $transaction->origine instanceof \BackedEnum
                                ? $transaction->origine->value
                                : $transaction->origine;

                        $isAutomatic =
                            $origine === \App\Enums\OrigineTransaction::OBJECTIF_EPARGNE->value;

                    @endphp



                    <div
                        class="
                            flex
                            items-center
                            justify-between
                            gap-4
                            border-b
                            border-line/60
                            py-4
                            last:border-0
                        "
                    >

                        <div>

                            
                            <div class="flex flex-wrap items-center gap-2">

                                <p class="font-medium text-ink">
                                    {{ $transaction->description
                                        ?: ($isRevenu ? 'Revenu' : 'Dépense')
                                    }}
                                </p>

                                @if ($isAutomatic)

                                    <span
                                        class="
                                            inline-flex
                                            rounded-full
                                            bg-violet-soft
                                            px-2.5
                                            py-1
                                            text-xs
                                            font-medium
                                            text-violet
                                        "
                                    >
                                        Épargne automatique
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

                                {{ optional($transaction->date)
                                    ?->format('d/m/Y')
                                    ?? $transaction->date
                                }}

                                ·

                                {{
                                    $transaction->categorie?->nom
                                    ?? 'Sans catégorie'
                                }}

                            </p>

                        </div>


                        <p
                            @class([
                                'font-semibold tabular-nums',
                                'text-primary' => $isRevenu,
                                'text-danger' => !$isRevenu,
                            ])
                        >

                            {{ $isRevenu ? '+' : '-' }}

                            {{ number_format(
                                $transaction->montant,
                                3,
                                ',',
                                ' '
                            ) }}

                            DT

                        </p>

                    </div>


                @empty

                    <div
                        class="
                            mt-6
                            rounded-2xl
                            border
                            border-dashed
                            border-line
                            p-10
                            text-center
                        "
                    >

                        <p
                            class="
                                font-medium
                                text-ink
                            "
                        >
                            Aucune transaction pour l'instant
                        </p>


                        <p
                            class="
                                mt-2
                                text-sm
                                text-muted
                            "
                        >
                            Tes opérations apparaîtront ici.
                        </p>


                        <a
                            href="{{ route('transactions.create') }}"
                            class="
                                btn-primary
                                mt-5
                            "
                        >
                            Ajouter une transaction
                        </a>

                    </div>

                @endforelse

            </div>



            {{-- ACCÈS RAPIDES --}}
            <div
                class="
                    app-card
                    p-6
                "
            >

                <h2
                    class="
                        font-semibold
                        text-ink
                    "
                >
                    Accès rapides
                </h2>


                <div
                    class="
                        mt-5
                        space-y-3
                    "
                >

                    <a
                        href="{{ route('transactions.create') }}"
                        class="
                            btn-primary
                            w-full
                        "
                    >
                        Ajouter une transaction
                    </a>


                    @if (
                        Route::has(
                            'categories-personnalisees.index'
                        )
                    )

                        <a
                            href="{{ route(
                                'categories-personnalisees.index'
                            ) }}"
                            class="
                                btn-glass
                                w-full
                            "
                        >
                            Mes catégories
                        </a>

                    @endif


                    <a
                        href="{{ route('profile.edit') }}"
                        class="
                            btn-glass
                            w-full
                        "
                    >
                        Mon profil
                    </a>

                </div>

            </div>

        </section>

    </div>

</x-app-layout>
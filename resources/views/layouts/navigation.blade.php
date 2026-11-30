<?php

    $user = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | Initiales utilisateur
    |--------------------------------------------------------------------------
    */

    $initials = mb_strtoupper(
        mb_substr($user->prenom ?? '', 0, 1)
        .
        mb_substr($user->nom ?? '', 0, 1)
    );


    /*
    |--------------------------------------------------------------------------
    | Menu selon le rôle
    |--------------------------------------------------------------------------
    */

    if ($user->isAdministrateur()) {

        $menuItems = [

            [
                'label' => 'Vue plateforme',
                'route' => 'admin.dashboard',
                'active' => 'admin.dashboard',
            ],

            [
                
                'label' => 'Catégories globales',
                'route' => 'admin.categories-globales.index',
                'active' => 'admin.categories-globales.*',

            ],

            /*
            * Sprint 1 - Gestion des utilisateurs
            */
            [
                'label' => 'Utilisateurs',
                'route' => 'admin.users.index',
                'active' => 'admin.users.*',
            ],
        ];

    } else {

        $menuItems = [

            [
                'label' => 'Tableau de bord',
                'route' => 'dashboard',
                'active' => 'dashboard',
            ],

            [
                'label' => 'Transactions',
                'route' => 'transactions.index',
                'active' => 'transactions.*',
            ],

            [
                'label' => 'Catégories',
                'route' => 'categories-personnalisees.index',
                'active' => 'categories-personnalisees.*',
            ],

            
            [
                'label' => 'Budgets',
                'route' => 'budgets.index',
                'active' => 'budgets.*',
            ],

            [
                'label' => "Objectifs d'épargne",
                'route' => 'objectifs-epargne.index',
                'active' => 'objectifs-epargne.*',
            ],
        
            //Fonctionnalités des prochains sprints.
            
            [
                'label' => 'Assistant financier',
                'route' => null,
                'active' => null,
            ],
        ];
    }

?>



{{-- ========================================================= --}}
{{-- SIDEBAR DESKTOP --}}
{{-- ========================================================= --}}

<aside
    class="
        hidden
        min-h-[calc(100vh-2rem)]
        flex-col
        bg-gradient-to-b
        from-ink
        to-[#355578]
        p-5
        text-white
        lg:flex
    "
>

    {{-- ===================================================== --}}
    {{-- LOGO --}}
    {{-- ===================================================== --}}

    <a
        href="{{ route('home') }}"
        class="
            flex
            items-center
            gap-3
            px-2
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
                    text-white
                "
            >
                {{ $user->isAdministrateur()
                    ? 'Administration'
                    : 'Portefeuille'
                }}
            </p>


            <p
                class="
                    text-xs
                    text-[#8FB3B8]
                "
            >
                {{ $user->isAdministrateur()
                    ? 'Console plateforme'
                    : 'Finance personnelle'
                }}
            </p>

        </div>

    </a>



    {{-- ===================================================== --}}
    {{-- MENU --}}
    {{-- ===================================================== --}}

    <nav
        class="
            mt-10
            space-y-1
        "
    >

        @foreach ($menuItems as $item)

            @if (
                $item['route']
                && Route::has($item['route'])
            )

                <x-sidebar-link
                    :href="route($item['route'])"
                    :active="request()->routeIs($item['active'])"
                >
                    {{ $item['label'] }}
                </x-sidebar-link>

            @else

                {{-- Fonctionnalité pas encore développée --}}
                <div
                    class="
                        flex
                        cursor-not-allowed
                        items-center
                        gap-3
                        rounded-xl
                        px-4
                        py-3
                        text-sm
                        text-[#8FB3B8]/60
                    "
                >

                    <span
                        class="
                            h-1.5
                            w-1.5
                            rounded-full
                            bg-[#8FB3B8]/50
                        "
                    ></span>

                    {{ $item['label'] }}

                </div>

            @endif

        
        @endforeach

        {{-- Sprint 4 : Notifications --}}
        <div class="mt-4 border-t border-white/15 pt-4">
            <x-notification-bell />
        </div>

    </nav>




    {{-- ===================================================== --}}
    {{-- UTILISATEUR CONNECTÉ --}}
    {{-- ===================================================== --}}

    <div
        class="
            mt-auto
            border-t
            border-white/15
            pt-5
        "
    >

        <a
            href="{{ route('profile.edit') }}"
            class="
                flex
                items-center
                gap-3
                rounded-xl
                p-2
                transition
                hover:bg-white/10
            "
        >

            <span
                class="
                    flex
                    h-10
                    w-10
                    items-center
                    justify-center
                    rounded-full
                    bg-primary
                    text-sm
                    font-semibold
                    text-white
                    shadow-lg
                "
            >
                {{ $initials }}
            </span>


            <div class="min-w-0">

                <p
                    class="
                        truncate
                        text-sm
                        font-medium
                        text-white
                    "
                >
                    {{ $user->prenom }}
                    {{ $user->nom }}
                </p>


                <p
                    class="
                        text-xs
                        text-[#8FB3B8]
                    "
                >
                    Mon profil
                </p>

            </div>

        </a>



        {{-- Déconnexion --}}
        <form
            method="POST"
            action="{{ route('logout') }}"
            class="mt-3"
        >

            @csrf


            <button
                type="submit"
                class="
                    flex
                    w-full
                    items-center
                    gap-2
                    rounded-xl
                    px-3
                    py-2
                    text-left
                    text-sm
                    text-[#A9C2C7]
                    transition
                    hover:bg-white/10
                    hover:text-white
                "
            >

                <svg
                    viewBox="0 0 24 24"
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >

                    <path
                        d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"
                    />

                    <path d="M16 17l5-5-5-5" />

                    <path d="M21 12H9" />

                </svg>

                Déconnexion

            </button>

        </form>

    </div>

</aside>



{{-- ========================================================= --}}
{{-- NAVIGATION MOBILE --}}
{{-- ========================================================= --}}

<div
    x-data="{ open: false }"
    class="
        border-b
        border-white/60
        bg-ink
        text-white
        lg:hidden
    "
>

    <div
        class="
            flex
            items-center
            justify-between
            px-5
            py-4
        "
    >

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
                alt="Portefeuille"
                class="
                    h-10
                    w-10
                    rounded-xl
                    object-cover
                "
            >


            <span class="font-semibold">

                {{ $user->isAdministrateur()
                    ? 'Administration'
                    : 'Portefeuille'
                }}

            </span>

        </a>



        
    {{-- Sprint 4 : Notifications mobile --}}
    <div class="ml-auto mr-3">
        <x-notification-bell />
    </div>

    {{-- Bouton menu mobile --}}
    <button
        type="button"
        @click="open = !open"
        class="
            rounded-xl
            border
            border-white/20
            p-2
        "
    >
        ☰
    </button>

    </div>



    <div
        x-show="open"
        x-transition
        class="
            space-y-1
            border-t
            border-white/10
            px-4
            pb-5
            pt-3
        "
    >

        @foreach ($menuItems as $item)

            @if (
                $item['route']
                && Route::has($item['route'])
            )

                <x-sidebar-link
                    :href="route($item['route'])"
                    :active="request()->routeIs($item['active'])"
                >
                    {{ $item['label'] }}
                </x-sidebar-link>

            @else

                <div
                    class="
                        flex
                        cursor-not-allowed
                        items-center
                        gap-3
                        rounded-xl
                        px-4
                        py-3
                        text-sm
                        text-[#8FB3B8]/60
                    "
                >

                    <span
                        class="
                            h-1.5
                            w-1.5
                            rounded-full
                            bg-[#8FB3B8]/50
                        "
                    ></span>

                    {{ $item['label'] }}

                </div>

            @endif

        @endforeach



        <x-sidebar-link
            :href="route('profile.edit')"
            :active="request()->routeIs('profile.*')"
        >
            Mon profil
        </x-sidebar-link>



        <form
            method="POST"
            action="{{ route('logout') }}"
            class="pt-2"
        >

            @csrf


            <button
                type="submit"
                class="
                    w-full
                    rounded-xl
                    px-4
                    py-3
                    text-left
                    text-sm
                    text-[#A9C2C7]
                    transition
                    hover:bg-white/10
                    hover:text-white
                "
            >
                Déconnexion
            </button>

        </form>

    </div>

</div>
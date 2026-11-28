
<x-app-layout>

    {{-- ================================================= --}}
    {{-- EN-TÊTE --}}
    {{-- ================================================= --}}

    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Gestion des utilisateurs
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Consultez et gérez les comptes de la plateforme.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition">

                <span>←</span>
                Retour au tableau de bord

            </a>

        </div>

    </x-slot>


    {{-- ================================================= --}}
    {{-- CONTENU PRINCIPAL --}}
    {{-- ================================================= --}}

    <div class="py-8 bg-slate-50 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">


            {{-- ================================================= --}}
            {{-- NOTIFICATIONS SWEETALERT2 --}}
            {{-- ================================================= --}}

            @if (session('success'))

                <div
                    hidden
                    data-swal-flash
                    data-icon="success"
                    data-title="Opération réussie"
                    data-message="{{ session('success') }}"
                ></div>

            @endif


            @if (session('error'))

                <div
                    hidden
                    data-swal-flash
                    data-icon="error"
                    data-title="Une erreur est survenue"
                    data-message="{{ session('error') }}"
                ></div>

            @endif


            @if (session('info'))

                <div
                    hidden
                    data-swal-flash
                    data-icon="info"
                    data-title="Information"
                    data-message="{{ session('info') }}"
                ></div>

            @endif


            {{-- ================================================= --}}
            {{-- CARTES STATISTIQUES --}}
            {{-- ================================================= --}}

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">


                {{-- TOTAL UTILISATEURS --}}

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Total des utilisateurs
                            </p>

                            <h3 class="text-3xl font-semibold text-slate-800 mt-2">
                                {{ $totalUsers }}
                            </h3>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl">
                            ♙
                        </div>

                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Comptes enregistrés sur la plateforme
                    </p>

                </div>


                {{-- COMPTES ACTIFS --}}

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Comptes actifs
                            </p>

                            <h3 class="text-3xl font-semibold text-emerald-600 mt-2">
                                {{ $activeUsers }}
                            </h3>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 text-xl">
                            ✓
                        </div>

                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Utilisateurs pouvant accéder à leur espace
                    </p>

                </div>


                {{-- COMPTES SUSPENDUS --}}

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Comptes suspendus
                            </p>

                            <h3 class="text-3xl font-semibold text-red-600 mt-2">
                                {{ $suspendedUsers }}
                            </h3>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-600 text-xl">
                            !
                        </div>

                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Comptes temporairement désactivés
                    </p>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- LISTE DES UTILISATEURS --}}
            {{-- ================================================= --}}

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">


                {{-- EN-TÊTE DE LA LISTE --}}

                <div class="p-6 border-b border-slate-100">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>

                            <h3 class="text-lg font-bold text-slate-800">
                                Liste des utilisateurs
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Consultez les informations et gérez les statuts des comptes.
                            </p>

                        </div>

                        <div class="text-sm text-slate-500">

                            {{ $users->total() }} résultat(s)

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- RECHERCHE ET FILTRES --}}
                    {{-- ================================================= --}}

                    <form
                        method="GET"
                        action="{{ route('admin.users.index') }}"
                        class="mt-6"
                    >

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">


                            {{-- RECHERCHE --}}

                            <div class="md:col-span-2">

                                <label
                                    for="search"
                                    class="block text-sm font-medium text-slate-700 mb-2"
                                >
                                    Rechercher un utilisateur
                                </label>

                                <input
                                    type="text"
                                    id="search"
                                    name="search"
                                    value="{{ $search }}"
                                    placeholder="Nom, prénom ou adresse e-mail..."
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                                >

                            </div>


                            {{-- FILTRE PAR STATUT --}}

                            <div>

                                <label
                                    for="status"
                                    class="block text-sm font-medium text-slate-700 mb-2"
                                >
                                    Statut du compte
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:ring-blue-500"
                                >

                                    <option
                                        value="all"
                                        {{ $status === 'all' ? 'selected' : '' }}
                                    >
                                        Tous les comptes
                                    </option>

                                    <option
                                        value="active"
                                        {{ $status === 'active' ? 'selected' : '' }}
                                    >
                                        Comptes actifs
                                    </option>

                                    <option
                                        value="suspended"
                                        {{ $status === 'suspended' ? 'selected' : '' }}
                                    >
                                        Comptes suspendus
                                    </option>

                                </select>

                            </div>

                        </div>


                        {{-- BOUTONS --}}

                        <div class="flex flex-wrap gap-3 mt-4">

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-900 text-white text-sm font-medium hover:bg-blue-800 transition"
                            >

                                <span>⌕</span>
                                Rechercher

                            </button>


                            <a
                                href="{{ route('admin.users.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition"
                            >
                                Réinitialiser
                            </a>

                        </div>

                    </form>

                </div>


                {{-- ================================================= --}}
                {{-- TABLEAU DES UTILISATEURS --}}
                {{-- ================================================= --}}

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px] text-sm text-left">


                        {{-- EN-TÊTE DU TABLEAU --}}

                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs">

                            <tr>

                                <th class="px-6 py-4 font-semibold">
                                    Utilisateur
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Adresse e-mail
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Rôle
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Statut
                                </th>

                                <th class="px-6 py-4 font-semibold">
                                    Inscription
                                </th>

                                <th class="px-6 py-4 font-semibold text-center">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        {{-- CORPS DU TABLEAU --}}

                        <tbody class="divide-y divide-slate-100">


                            @forelse ($users as $user)

                                @php

                                    $isAdmin = $user->isAdministrateur();

                                    $isSelf = (int) $user->id === (int) auth()->id();

                                    $isActive = (bool) $user->is_active;

                                    $initials = strtoupper(
                                        mb_substr($user->prenom ?? '', 0, 1) .
                                        mb_substr($user->nom ?? '', 0, 1)
                                    );

                                @endphp


                                <tr class="hover:bg-slate-50 transition">


                                    {{-- INFORMATIONS UTILISATEUR --}}

                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center font-semibold shrink-0">

                                                {{ $initials }}

                                            </div>

                                            <div>

                                                <p class="font-semibold text-slate-800">

                                                    {{ $user->prenom }}
                                                    {{ $user->nom }}

                                                </p>

                                                <p class="text-xs text-slate-400 mt-1">

                                                    ID : {{ $user->id }}

                                                </p>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- EMAIL --}}

                                    <td class="px-6 py-5 text-slate-600">

                                        {{ $user->email }}

                                    </td>


                                    {{-- RÔLE --}}

                                    <td class="px-6 py-5">

                                        @if ($isAdmin)

                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-purple-50 text-purple-700 text-xs font-medium">

                                                Administrateur

                                            </span>

                                        @else

                                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">

                                                Utilisateur

                                            </span>

                                        @endif

                                    </td>


                                    {{-- STATUT --}}

                                    <td class="px-6 py-5">

                                        @if ($isActive)

                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-medium">

                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>

                                                Actif

                                            </span>

                                        @else

                                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium">

                                                <span class="w-2 h-2 rounded-full bg-red-500"></span>

                                                Suspendu

                                            </span>

                                        @endif

                                    </td>


                                    {{-- DATE D'INSCRIPTION --}}

                                    <td class="px-6 py-5 text-slate-500">

                                        {{ $user->created_at?->format('d/m/Y') ?? '—' }}

                                    </td>


                                    {{-- ACTIONS --}}

                                    <td class="px-6 py-5 text-center">

                                        <div class="flex justify-center items-center gap-2">


                                            {{-- PROTECTION DES ADMINISTRATEURS --}}

                                            @if ($isAdmin)

                                                <span class="text-xs text-slate-400">
                                                    Compte protégé
                                                </span>


                                            {{-- PROTECTION DE SON PROPRE COMPTE --}}

                                            @elseif ($isSelf)

                                                <span class="text-xs text-slate-400">
                                                    Votre compte
                                                </span>


                                            {{-- SUSPENDRE --}}

                                            @elseif ($isActive)

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.users.suspend', $user) }}"
                                                    data-swal-confirm
                                                    data-swal-title="Suspendre ce compte ?"
                                                    data-swal-text="Cet utilisateur ne pourra plus accéder à son espace personnel."
                                                    data-swal-icon="warning"
                                                    data-swal-confirm-text="Oui, suspendre"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition"
                                                    >

                                                        Suspendre

                                                    </button>

                                                </form>


                                            {{-- RÉACTIVER --}}

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.users.activate', $user) }}"
                                                    data-swal-confirm
                                                    data-swal-title="Réactiver ce compte ?"
                                                    data-swal-text="Cet utilisateur pourra de nouveau accéder à son espace personnel."
                                                    data-swal-icon="question"
                                                    data-swal-confirm-text="Oui, réactiver"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center px-3 py-2 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100 transition"
                                                    >

                                                        Réactiver

                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                {{-- AUCUN RÉSULTAT --}}

                                <tr>

                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-3xl mb-4">

                                                ♙

                                            </div>

                                            <h3 class="text-base font-semibold text-slate-700">

                                                Aucun utilisateur trouvé

                                            </h3>

                                            <p class="text-sm text-slate-400 mt-2">

                                                Aucun compte ne correspond à votre recherche.

                                            </p>

                                            <a
                                                href="{{ route('admin.users.index') }}"
                                                class="mt-4 text-sm text-blue-700 font-medium hover:underline"
                                            >
                                                Afficher tous les utilisateurs
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse


                        </tbody>

                    </table>

                </div>


                {{-- ================================================= --}}
                {{-- PAGINATION --}}
                {{-- ================================================= --}}

                @if ($users->hasPages())

                    <div class="px-6 py-5 border-t border-slate-100">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">


                            {{-- INFORMATIONS PAGINATION --}}

                            <p class="text-sm text-slate-500">

                                Affichage de

                                <span class="font-semibold text-slate-700">
                                    {{ $users->firstItem() }}
                                </span>

                                à

                                <span class="font-semibold text-slate-700">
                                    {{ $users->lastItem() }}
                                </span>

                                sur

                                <span class="font-semibold text-slate-700">
                                    {{ $users->total() }}
                                </span>

                                utilisateurs

                            </p>


                            {{-- LIENS PAGINATION --}}

                            <div>
                                {{ $users->links() }}
                            </div>

                        </div>

                    </div>

                @endif


            </div>

        </div>

    </div>

</x-app-layout>

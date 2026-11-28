
<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Gestion des utilisateurs
        </h1>
        <p class="text-slate-500 mt-1">
            Consultez et gérez les comptes de la plateforme.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-green-50 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4">Utilisateur</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Rôle</th>
                        <th class="px-6 py-4">Statut</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($users as $user)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $user->prenom }} {{ $user->nom }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $user->isAdministrateur()
                                    ? 'Administrateur'
                                    : 'Utilisateur' }}
                            </td>

                            <td class="px-6 py-4">
                                @if($user->is_active)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                        Actif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Suspendu
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">

                                @if(!$user->isAdministrateur()
                                    && $user->id !== auth()->id())

                                    @if($user->is_active)

                                        <form method="POST"
                                              action="{{ route('admin.users.suspend', $user) }}"
                                              onsubmit="return confirm('Voulez-vous vraiment suspendre ce compte ?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-semibold">
                                                Suspendre
                                            </button>

                                        </form>

                                    @else

                                        <form method="POST"
                                              action="{{ route('admin.users.activate', $user) }}"
                                              onsubmit="return confirm('Voulez-vous réactiver ce compte ?')">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="px-4 py-2 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 font-semibold">
                                                Activer
                                            </button>

                                        </form>

                                    @endif

                                @else

                                    <span class="text-slate-400 text-xs">
                                        Non autorisé
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-6 py-8 text-center text-slate-500">
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4">
            {{ $users->links() }}
        </div>

    </div>
</div>

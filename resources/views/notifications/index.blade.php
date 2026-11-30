
<x-app-layout>
    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- En-tête -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Mes notifications
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Consultez vos alertes et informations importantes.
                    </p>
                </div>

                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Tout marquer comme lu
                    </button>
                </form>
            </div>

            <!-- Message de confirmation -->
            @if(session('success'))
                <div class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Liste -->
            <div class="space-y-4">

                @forelse($notifications as $notification)
                    @php
                        $type = $notification->data['type'] ?? '';
                        $unread = is_null($notification->read_at);

                        $icon = match ($type) {
                            'depense_inhabituelle' => '⚠️',
                            'budget_depasse' => '💳',
                            'nouvelle_inscription' => '👤',
                            default => '🔔',
                        };
                    @endphp

                    <div class="bg-white rounded-xl shadow-sm border p-5
                        {{ $unread ? 'border-indigo-300' : 'border-gray-200' }}">

                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">

                            <div class="flex items-start gap-3 flex-1">
                                <div class="text-2xl">
                                    {{ $icon }}
                                </div>

                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="font-semibold text-gray-900">
                                            {{ $notification->data['titre'] ?? 'Notification' }}
                                        </h2>

                                        @if($unread)
                                            <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                                                Non lue
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-gray-600 text-sm mt-2">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-3">
                                        {{ $notification->created_at->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-3 sm:flex-col sm:items-end">

                                @if($unread)
                                    <form method="POST"
                                        action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                            Marquer comme lue
                                        </button>
                                    </form>
                                @endif

                                <form method="POST"
                                    action="{{ route('notifications.destroy', $notification->id) }}"
                                    onsubmit="return confirm('Supprimer cette notification ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        Supprimer
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                @empty
                    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                        <div class="text-4xl mb-3">🔔</div>
                        <h2 class="font-semibold text-gray-800">
                            Aucune notification
                        </h2>
                        <p class="text-sm text-gray-500 mt-2">
                            Vous n'avez aucune notification pour le moment.
                        </p>
                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>

        </div>
    </div>
</x-app-layout>


<x-app-layout>

@php
    $totalAccounts = $activeUsers + $suspendedUsers;

    /*
    |--------------------------------------------------------------------------
    | Descriptions dynamiques des segments financiers
    |--------------------------------------------------------------------------
    | Les descriptions sont déterminées à partir des centroïdes K-Means.
    | Elles ne dépendent plus des numéros Segment 1 / Segment 2.
    */

    $centroidsPath = storage_path(
        'app/private/analytics/output/segmentation_centroids.json'
    );

    $segmentDescriptions = [];

    if (is_file($centroidsPath)) {

        $centroids = json_decode(
            file_get_contents($centroidsPath),
            true
        );

        if (is_array($centroids) && count($centroids) === 2) {

            $sortedCentroids = collect($centroids)
                ->filter(fn ($item) =>
                    isset(
                        $item['segment'],
                        $item['centroid']['depenses_moyennes']
                    )
                )
                ->sortBy(fn ($item) =>
                    (float) $item['centroid']['depenses_moyennes']
                )
                ->values();

            if ($sortedCentroids->count() === 2) {

                $moderate = $sortedCentroids[0];
                $higher = $sortedCentroids[1];

                $moderateValue = (float)
                    $moderate['centroid']['depenses_moyennes'];

                $higherValue = (float)
                    $higher['centroid']['depenses_moyennes'];

                if ($moderateValue < $higherValue) {

                    $segmentDescriptions[$moderate['segment']] = [
                        'title' => 'Dépenses plus modérées',
                        'description' =>
                            'Ce groupe présente des dépenses moyennes '
                            . 'plus faibles que l’autre groupe.',
                    ];

                    $segmentDescriptions[$higher['segment']] = [
                        'title' => 'Dépenses plus élevées',
                        'description' =>
                            'Ce groupe présente des dépenses moyennes '
                            . 'plus élevées que l’autre groupe.',
                    ];

                } else {

                    foreach ($sortedCentroids as $item) {

                        $segmentDescriptions[$item['segment']] = [
                            'title' => 'Dépenses similaires',
                            'description' =>
                                'Les deux groupes présentent des dépenses '
                                . 'moyennes similaires.',
                        ];
                    }
                }
            }
        }
    }

    $segmentLabels = array_keys($segmentCounts);
    $segmentValues = array_values($segmentCounts);

    $money = fn ($value) => number_format(
        (float) (string) ($value ?? 0),
        3,
        ',',
        ' '
    );
@endphp

<div class="space-y-7">

    {{-- EN-TÊTE --}}
    <div>
        <h1 class="text-2xl font-semibold text-[#0F2236]">
            Vue plateforme
        </h1>

        <p class="mt-1 text-[#647178]">
            {{ now()->locale('fr')->translatedFormat('d F Y') }}
        </p>
    </div>

    {{-- 1. STATISTIQUES GÉNÉRALES --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-[28px] bg-white p-7 shadow-sm">
            <p class="text-sm text-[#647178]">
                Utilisateurs
            </p>

            <p class="mt-3 font-serif text-4xl text-[#0F2236]">
                {{ $stats['totalUsers'] }}
            </p>

            <p class="mt-3 text-xs text-[#647178]">
                Comptes utilisateurs enregistrés
            </p>
        </div>

        <div class="rounded-[28px] bg-gradient-to-br
                    from-[#0F2236] to-[#1B4079]
                    p-7 text-white shadow-lg">

            <p class="text-sm text-[#A9C4C8]">
                Transactions enregistrées
            </p>

            <p class="mt-3 font-serif text-4xl">
                {{ $stats['transactions'] }}
            </p>

            <p class="mt-3 text-xs text-[#A9C4C8]">
                Toutes les transactions de la plateforme
            </p>
        </div>

        <div class="rounded-[28px] bg-white p-7 shadow-sm">
            <p class="text-sm text-[#647178]">
                Catégories globales
            </p>

            <p class="mt-3 font-serif text-4xl text-[#4E6A24]">
                {{ $stats['globalCategories'] }}
            </p>

            <p class="mt-3 text-xs text-[#647178]">
                Catégories disponibles pour les utilisateurs
            </p>
        </div>

    </div>

    {{-- 2. GRAPHIQUES --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- ÉTAT DES COMPTES --}}
        <section class="rounded-[28px] bg-white p-7 shadow-sm">

            <h2 class="text-lg font-semibold text-[#0F2236]">
                État des comptes
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Répartition des comptes actifs et suspendus.
            </p>

            @if($totalAccounts > 0)

                <div class="mx-auto mt-6 h-64 max-w-sm">
                    <canvas id="accountsChart"></canvas>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-4">

                    <div class="rounded-2xl bg-[#F5F7FB] p-4">
                        <p class="text-sm text-[#647178]">
                            Comptes actifs
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-[#1B4079]">
                            {{ $activeUsers }}
                        </p>

                        <p class="text-xs text-[#647178]">
                            {{ number_format($activeUsers / $totalAccounts * 100, 1, ',', ' ') }} %
                        </p>
                    </div>

                    <div class="rounded-2xl bg-[#F5F1FA] p-4">
                        <p class="text-sm text-[#647178]">
                            Comptes suspendus
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-[#8065A8]">
                            {{ $suspendedUsers }}
                        </p>

                        <p class="text-xs text-[#647178]">
                            {{ number_format($suspendedUsers / $totalAccounts * 100, 1, ',', ' ') }} %
                        </p>
                    </div>

                </div>

            @else

                <p class="mt-6 text-sm text-[#647178]">
                    Aucun compte utilisateur enregistré.
                </p>

            @endif

        </section>

        {{-- RÉPARTITION DES PROFILS --}}
        <section class="rounded-[28px] bg-white p-7 shadow-sm">

            <h2 class="text-lg font-semibold text-[#0F2236]">
                Répartition des profils financiers
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Groupes d'utilisateurs présentant des
                comportements financiers similaires.
            </p>

            @if(count($segmentValues) > 0)

                <div class="mx-auto mt-6 h-64 max-w-sm">
                    <canvas id="segmentsChart"></canvas>
                </div>

                <div class="mt-5 space-y-3">

                    @foreach($segmentCounts as $segmentName => $count)

                        @php
                            $description = $segmentDescriptions[$segmentName] ?? null;
                        @endphp

                        <div class="rounded-2xl bg-[#FBFAF6] p-4">

                            <div class="flex flex-wrap items-center
                                        justify-between gap-2">

                                <p class="font-semibold text-[#0F2236]">
                                    {{ $segmentName }}
                                </p>

                                <span class="text-xs text-[#647178]">
                                    {{ $count }} utilisateur(s)
                                </span>

                            </div>

                            @if($description)

                                <p class="mt-2 text-sm font-medium text-[#4E6A24]">
                                    {{ $description['title'] }}
                                </p>

                                <p class="mt-1 text-xs leading-5 text-[#647178]">
                                    {{ $description['description'] }}
                                </p>

                            @else

                                <p class="mt-2 text-xs text-[#647178]">
                                    Profil financier identifié par l'analyse.
                                </p>

                            @endif

                        </div>

                    @endforeach

                </div>

                <p class="mt-4 text-xs text-[#647178]">
                    Ces profils sont établis à partir des données
                    analysées et peuvent évoluer.
                </p>

            @else

                <p class="mt-6 text-sm text-[#647178]">
                    Aucun résultat de segmentation disponible.
                </p>

            @endif

        </section>

    </div>

    {{-- 3. INDICATEURS INDIVIDUELS --}}
    <section class="rounded-[28px] bg-white p-7 shadow-sm">

        <div class="mb-6">
            <h2 class="text-lg font-semibold text-[#0F2236]">
                Indicateurs de l'utilisateur
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Consultez la synthèse financière d'un utilisateur.
            </p>
        </div>

        {{-- SÉLECTION DE L'UTILISATEUR --}}
        <form method="GET"
              action="{{ url()->current() }}"
              class="mb-7">

            <label for="user_id"
                   class="mb-2 block text-sm font-medium text-[#0F2236]">
                Sélectionner un utilisateur
            </label>

            <select id="user_id"
                    name="user_id"
                    onchange="this.form.submit()"
                    class="w-full rounded-2xl border-[#DFDCD1]
                           bg-[#FBFAF6] px-4 py-3
                           text-sm text-[#0F2236]
                           focus:border-[#4E6A24]
                           focus:ring-[#4E6A24]">

                <option value="">
                    -- Choisir un utilisateur --
                </option>

                @foreach($users as $user)

                    <option value="{{ $user->id }}"
                        @selected(
                            $selectedUser &&
                            $selectedUser->id === $user->id
                        )>

                        {{ $user->prenom }} {{ $user->nom }}
                        ({{ $user->email }})

                    </option>

                @endforeach

            </select>

        </form>

        @if($selectedUser && $financialIndicators)

            @php
                $segmentName = $selectedSegment['segment'] ?? null;

                $profileDescription = $segmentName
                    ? ($segmentDescriptions[$segmentName] ?? null)
                    : null;
            @endphp

            <div class="mb-5 rounded-2xl bg-[#FBFAF6] px-5 py-4">
                <p class="font-semibold text-[#0F2236]">
                    {{ $selectedUser->prenom }} {{ $selectedUser->nom }}
                </p>

                <p class="mt-1 text-xs text-[#647178]">
                    Synthèse du mois :
                    {{ $financialIndicators['mois'] ?? '' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- SOLDE --}}
                <div class="rounded-2xl bg-[#FBFAF6] p-5">

                    <p class="text-sm text-[#647178]">
                        Solde disponible
                    </p>

                    <p class="mt-3 font-serif text-2xl text-[#0F2236]">
                        {{ $money($financialIndicators['solde'] ?? 0) }} DT
                    </p>

                </div>

                {{-- REVENUS --}}
                <div class="rounded-2xl bg-[#F1F5E9] p-5">

                    <p class="text-sm text-[#647178]">
                        Revenus du mois
                    </p>

                    <p class="mt-3 font-serif text-2xl text-[#4E6A24]">
                        {{ $money($financialIndicators['revenus'] ?? 0) }} DT
                    </p>

                </div>

                {{-- DÉPENSES --}}
                <div class="rounded-2xl bg-[#F9EEEE] p-5">

                    <p class="text-sm text-[#647178]">
                        Dépenses du mois
                    </p>

                    <p class="mt-3 font-serif text-2xl text-[#B23B3A]">
                        {{ $money($financialIndicators['depenses'] ?? 0) }} DT
                    </p>

                </div>

                {{-- SEGMENT --}}
                <div class="rounded-2xl bg-[#F5F1FA] p-5">

                    <p class="text-sm text-[#647178]">
                        Segment financier
                    </p>

                    @if($segmentName)

                        <p class="mt-3 font-serif text-2xl text-[#8065A8]">
                            {{ $segmentName }}
                        </p>

                        @if($profileDescription)

                            <p class="mt-2 text-sm font-medium text-[#0F2236]">
                                {{ $profileDescription['title'] }}
                            </p>

                            <p class="mt-1 text-xs leading-5 text-[#647178]">
                                {{ $profileDescription['description'] }}
                            </p>

                        @endif

                    @else

                        <p class="mt-3 text-sm text-[#647178]">
                            Profil non disponible.
                        </p>

                    @endif

                </div>

            </div>

        @else

            <div class="rounded-2xl bg-[#FBFAF6] p-6
                        text-center text-sm text-[#647178]">

                Sélectionnez un utilisateur pour consulter
                ses indicateurs financiers.

            </div>

        @endif

    </section>

</div>

{{-- GRAPHIQUES CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js est indisponible.');
        return;
    }

    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = '#647178';

    const accountsCanvas = document.getElementById('accountsChart');

    if (accountsCanvas) {

        new Chart(accountsCanvas, {
            type: 'doughnut',

            data: {
                labels: ['Comptes actifs', 'Comptes suspendus'],

                datasets: [{
                    data: @json([$activeUsers, $suspendedUsers]),
                    backgroundColor: ['#1B4079', '#8065A8'],
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + ' : ' +
                                    context.parsed + ' compte(s)';
                            }
                        }
                    }
                }
            }
        });
    }

    const segmentsCanvas = document.getElementById('segmentsChart');

    if (segmentsCanvas) {

        new Chart(segmentsCanvas, {
            type: 'doughnut',

            data: {
                labels: @json($segmentLabels),

                datasets: [{
                    data: @json($segmentValues),
                    backgroundColor: [
                        '#4E6A24',
                        '#1B4079',
                        '#8065A8',
                        '#D69B36',
                        '#71969B'
                    ],
                    borderColor: '#FFFFFF',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return context.label + ' : ' +
                                    context.parsed + ' utilisateur(s)';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

</x-app-layout>

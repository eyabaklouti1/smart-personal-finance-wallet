
<x-app-layout>

@php
    $money = fn($value) => number_format(
        (float) (string) ($value ?? 0),
        3,
        ',',
        ' '
    );

    $progressWidth = fn($value) => max(0, min(100, (float) $value));
@endphp

<div class="space-y-7 pb-8">

    {{-- EN-TÊTE --}}
    <div>
        <h1 class="text-2xl font-semibold text-[#0F2236]">
            Bonjour {{ $user->prenom }}
        </h1>

        <p class="mt-1 text-[#647178]">
            {{ now()->locale('fr')->translatedFormat('F Y') }}
            · Voici votre situation financière
        </p>
    </div>

    {{-- 1. INDICATEURS FINANCIERS --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">

        {{-- SOLDE --}}
        <div class="rounded-[28px] bg-gradient-to-br
                    from-[#0F2236] to-[#1B4079]
                    p-7 text-white shadow-xl lg:col-span-5">

            <p class="text-sm text-[#A9C4C8]">
                Solde disponible
            </p>

            <div class="mt-3 flex flex-wrap items-baseline gap-2">
                <span class="font-serif text-4xl sm:text-5xl">
                    {{ $money($soldeDisponible) }}
                </span>
                <span class="text-sm text-[#A9C4C8]">DT</span>
            </div>

            <p class="mt-4 text-xs text-[#A9C4C8]">
                Votre solde actuel
            </p>
        </div>

        {{-- REVENUS --}}
        <div class="rounded-[28px] bg-white p-7 shadow-sm lg:col-span-3">
            <p class="text-sm text-[#647178]">Revenus du mois</p>

            <p class="mt-4 font-serif text-3xl text-[#4E6A24]">
                {{ $money($revenusMois) }}
            </p>

            <p class="mt-2 text-xs text-[#647178]">DT</p>
        </div>

        {{-- DÉPENSES --}}
        <div class="rounded-[28px] bg-white p-7 shadow-sm lg:col-span-4">
            <p class="text-sm text-[#647178]">Dépenses du mois</p>

            <p class="mt-4 font-serif text-3xl text-[#B23B3A]">
                {{ $money($depensesMois) }}
            </p>

            <p class="mt-2 text-xs text-[#647178]">DT</p>
        </div>

    </div>

    {{-- 2. ÉVOLUTION FINANCIÈRE --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">

        <div class="rounded-[28px] bg-white p-7 shadow-sm xl:col-span-8">

            <div class="mb-6">
                <h2 class="text-lg font-semibold text-[#0F2236]">
                    Évolution de vos finances
                </h2>

                <p class="mt-1 text-sm text-[#647178]">
                    Comparaison de vos revenus et dépenses sur six mois.
                </p>
            </div>

            <div class="relative h-[300px] w-full">
                <canvas id="financialEvolutionChart"></canvas>
            </div>

        </div>

        {{-- RÉPARTITION DES DÉPENSES --}}
        <div class="rounded-[28px] bg-white p-7 shadow-sm xl:col-span-4">

            <h2 class="text-lg font-semibold text-[#0F2236]">
                Répartition des dépenses
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Par catégorie durant le mois actuel.
            </p>

            @if(count($chartData['categories']['labels']) > 0)

                <div class="relative mx-auto mt-6 h-[240px] max-w-[300px]">
                    <canvas id="categoryChart"></canvas>
                </div>

            @else

                <div class="mt-8 rounded-2xl bg-[#FBFAF6] p-6 text-center">
                    <p class="text-sm text-[#647178]">
                        Aucune dépense à répartir pour ce mois.
                    </p>
                </div>

            @endif

        </div>

    </div>

    

    {{-- 4. SUIVI DES BUDGETS --}}
    <div class="rounded-[28px] bg-white p-7 shadow-sm">

        <div class="mb-7">
            <h2 class="text-lg font-semibold text-[#0F2236]">
                Suivi de vos budgets
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Consultez le niveau de consommation de chaque budget.
            </p>
        </div>

        @if($budgets->isNotEmpty())

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                @foreach($budgets as $item)

                    @php
                        $budget = $item['budget'];
                        $ind = $item['indicators'];

                        $progress = (float) $ind['progression'];

                        $color = $ind['est_depasse']
                            ? '#B23B3A'
                            : ($progress >= 80 ? '#D69B36' : '#4E6A24');

                        $circleValue = min(100, max(0, $progress));
                    @endphp

                    <div class="rounded-2xl border border-[#E8E6DF]
                                bg-[#FBFAF6] p-5">

                        <h3 class="mb-5 font-semibold text-[#0F2236]">
                            {{ $budget->categorie?->nom ?? 'Budget' }}
                        </h3>

                        <div class="flex flex-col items-center gap-5 sm:flex-row">

                            {{-- CERCLE DE PROGRESSION --}}
                            <div class="relative h-40 w-40 shrink-0">

                                <canvas
                                    class="budget-circle"
                                    data-progress="{{ $circleValue }}"
                                    data-color="{{ $color }}"
                                    data-label="{{ number_format($progress, 1, ',', ' ') }}%">
                                </canvas>

                                <div class="pointer-events-none absolute inset-0
                                            flex flex-col items-center justify-center">

                                    <span class="text-3xl font-bold text-[#0F2236]">
                                        {{ number_format($progress, 1, ',', ' ') }}%
                                    </span>

                                    <span class="mt-1 text-xs text-[#647178]">
                                        Utilisé
                                    </span>

                                </div>

                            </div>

                            {{-- INFORMATIONS DU BUDGET --}}
                            <div class="w-full space-y-4">

                                <div>
                                    <p class="text-xs text-[#647178]">
                                        Montant consommé
                                    </p>

                                    <p class="mt-1 text-xl font-semibold text-[#0F2236]">
                                        {{ $money($ind['montant_utilise']) }} DT
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-[#647178]">
                                        Budget total
                                    </p>

                                    <p class="mt-1 text-lg font-semibold text-[#0F2236]">
                                        {{ $money($budget->montant_limite) }} DT
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-[#647178]">
                                        {{ $ind['est_depasse'] ? 'Dépassement' : 'Montant restant' }}
                                    </p>

                                    <p class="mt-1 text-lg font-semibold
                                        {{ $ind['est_depasse'] ? 'text-[#B23B3A]' : 'text-[#4E6A24]' }}">

                                        {{ $money(
                                            $ind['est_depasse']
                                                ? $ind['depassement']
                                                : $ind['montant_restant']
                                        ) }} DT

                                    </p>
                                </div>

                            </div>

                        </div>

                        @if($ind['est_depasse'])

                            <p class="mt-5 rounded-xl bg-[#F6DEDD] p-3 text-sm text-[#B23B3A]">
                                Attention : la limite de ce budget est dépassée.
                            </p>

                        @elseif($progress >= 80)

                            <p class="mt-5 rounded-xl bg-[#F8EDD8] p-3 text-sm text-[#9A6B20]">
                                Attention : vous approchez de la limite de votre budget.
                            </p>

                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-2xl bg-[#FBFAF6] p-6 text-center">
                <p class="text-sm text-[#647178]">
                    Vous n'avez pas encore créé de budget pour ce mois.
                </p>
            </div>

        @endif

    </div>

    {{-- 5. OBJECTIFS D'ÉPARGNE --}}
    <div class="rounded-[28px] bg-white p-7 shadow-sm">

        <div class="mb-7">
            <h2 class="text-lg font-semibold text-[#0F2236]">
                Vos objectifs d'épargne
            </h2>

            <p class="mt-1 text-sm text-[#647178]">
                Suivez votre progression vers vos objectifs.
            </p>
        </div>

        @if($objectifsEpargne->isNotEmpty())

            <div class="space-y-6">

                @foreach($objectifsEpargne as $item)

                    @php
                        $objectif = $item['objectif'];
                        $progress = (float) $item['progression'];
                    @endphp

                    <div class="rounded-2xl border border-[#E8E6DF] p-5">

                        <div class="flex flex-wrap items-center justify-between gap-3">

                            <h3 class="font-semibold text-[#0F2236]">
                                {{ $objectif->nom }}
                            </h3>

                            @if($item['estAtteint'])

                                <span class="rounded-full bg-[#E7ECD9] px-3 py-1 text-xs font-semibold text-[#4E6A24]">
                                    Objectif atteint
                                </span>

                            @else

                                <span class="rounded-full bg-[#ECE7F6] px-3 py-1 text-xs font-semibold text-[#6E5B9A]">
                                    En cours
                                </span>

                            @endif

                        </div>

                        {{-- INDICATEUR HORIZONTAL --}}
                        <div class="mt-5 flex items-center gap-3">

                            <div class="h-4 flex-1 overflow-hidden rounded-full bg-[#E8E6DF]">

                                <div class="h-full rounded-full
                                            bg-gradient-to-r from-[#78983D] to-[#4E6A24]
                                            transition-all duration-500"
                                     style="width: {{ $progressWidth($progress) }}%">
                                </div>

                            </div>

                            <span class="min-w-[55px] text-right text-sm font-bold text-[#4E6A24]">
                                {{ number_format($progress, 1, ',', ' ') }}%
                            </span>

                        </div>

                        {{-- MONTANTS --}}
                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

                            <div>
                                <p class="text-xs text-[#647178]">
                                    Montant épargné
                                </p>

                                <p class="mt-1 font-semibold text-[#0F2236]">
                                    {{ $money($objectif->montant_actuel) }} DT
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-[#647178]">
                                    Montant cible
                                </p>

                                <p class="mt-1 font-semibold text-[#0F2236]">
                                    {{ $money($objectif->montant_cible) }} DT
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-[#647178]">
                                    Montant restant
                                </p>

                                <p class="mt-1 font-semibold text-[#4E6A24]">
                                    {{ $money($item['montantRestant']) }} DT
                                </p>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-2xl bg-[#FBFAF6] p-6 text-center">
                <p class="text-sm text-[#647178]">
                    Vous n'avez pas encore créé d'objectif d'épargne.
                </p>
            </div>

        @endif

    </div>

    {{-- 6. PRÉVISIONS DES DÉPENSES --}}
    <div class="rounded-[28px] bg-white p-7 shadow-sm">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

            <div>
                <h2 class="text-lg font-semibold text-[#0F2236]">
                    Prévision de vos dépenses
                </h2>

                <p class="mt-1 text-sm text-[#647178]">
                    Estimation basée sur votre historique financier.
                </p>
            </div>

            <span class="rounded-full bg-[#ECE7F6] px-4 py-2 text-xs font-semibold text-[#6E5B9A]">
                Prévision financière
            </span>

        </div>

        @if($forecast)

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="rounded-2xl bg-[#FBFAF6] p-5">
                    <p class="text-sm text-[#647178]">
                        Dernier mois observé
                    </p>

                    <p class="mt-3 text-xl font-semibold text-[#0F2236]">
                        {{ $forecast['dernier_mois_observe'] ?? 'Non disponible' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-[#FBFAF6] p-5">
                    <p class="text-sm text-[#647178]">
                        Mois prévisionnel
                    </p>

                    <p class="mt-3 text-xl font-semibold text-[#0F2236]">
                        {{ $moisPrevisionnel ?? 'Non disponible' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-[#0F2236] p-5 text-white">
                    <p class="text-sm text-[#A9C4C8]">
                        Dépenses prévisionnelles
                    </p>

                    <p class="mt-3 font-serif text-3xl">
                        {{ $money($prevision) }}
                        <span class="text-sm">DT</span>
                    </p>
                </div>

            </div>

            <div class="mt-8">
                <h3 class="mb-4 font-semibold text-[#0F2236]">
                    Historique et évolution prévisionnelle
                </h3>

                <div class="relative h-[300px]">
                    <canvas id="forecastChart"></canvas>
                </div>
            </div>

        @else

            <p class="rounded-2xl bg-[#FBFAF6] p-6 text-sm text-[#647178]">
                Les prévisions ne sont pas encore disponibles.
            </p>

        @endif

    </div>

    {{-- 7. DÉTECTION DES DÉPENSES INHABITUELLES --}}
    <div class="rounded-[28px] bg-white p-7 shadow-sm">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

            <div>
                <h2 class="text-lg font-semibold text-[#0F2236]">
                    Détection des dépenses inhabituelles
                </h2>

                <p class="mt-1 text-sm text-[#647178]">
                    Vérifiez les opérations qui s'écartent de vos habitudes financières.
                </p>
            </div>

            <span class="rounded-full bg-[#ECE7F6] px-4 py-2 text-xs font-semibold text-[#6E5B9A]">
                Analyse intelligente
            </span>

        </div>

        @if($anomalies->isNotEmpty())

            <div class="mb-5 rounded-2xl bg-[#F6DEDD] p-5">
                <p class="font-semibold text-[#A83232]">
                    {{ $anomalies->count() }}
                    dépense(s) inhabituelle(s) détectée(s).
                </p>

                <p class="mt-1 text-sm text-[#765050]">
                    Nous vous conseillons de vérifier les opérations suivantes.
                </p>
            </div>

            <div class="space-y-3">

                @foreach($anomalies as $anomalie)

                    <div class="flex flex-col justify-between gap-3 rounded-2xl
                                border border-[#F0D7D5] bg-[#FFFCFC]
                                p-5 sm:flex-row sm:items-center">

                        <div>
                            <p class="font-semibold text-[#0F2236]">
                                {{ $anomalie['categorie'] ?? 'Sans catégorie' }}
                            </p>

                            <p class="mt-1 text-sm text-[#647178]">
                                Date :
                                {{ sprintf(
                                    '%02d/%02d',
                                    (int) ($anomalie['jour'] ?? 0),
                                    (int) ($anomalie['mois'] ?? 0)
                                ) }}
                            </p>
                        </div>

                        <div class="sm:text-right">
                            <p class="font-semibold text-[#B23B3A]">
                                {{ $money($anomalie['montant'] ?? 0) }} DT
                            </p>

                            <span class="mt-1 inline-block rounded-full
                                         bg-[#F6DEDD] px-3 py-1
                                         text-xs font-semibold text-[#B23B3A]">
                                À vérifier
                            </span>
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="flex items-start gap-4 rounded-2xl bg-[#E7ECD9] p-6">

                <div class="flex h-10 w-10 shrink-0 items-center
                            justify-center rounded-full bg-white text-[#4E6A24]">
                    ✓
                </div>

                <div>
                    <p class="font-semibold text-[#4E6A24]">
                        Aucune anomalie détectée.
                    </p>

                    <p class="mt-1 text-sm text-[#647178]">
                        Aucune dépense inhabituelle n'a été signalée
                        dans les données analysées.
                    </p>
                </div>

            </div>

        @endif

    </div>

</div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const data = @json($chartData);

    if (typeof Chart === 'undefined') {
        console.error('Chart.js n’a pas pu être chargé.');
        return;
    }

    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = '#647178';

    const green = '#4E6A24';
    const red = '#B23B3A';
    const purple = '#8065A8';

    const moneyFormat = value =>
        new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 3,
            maximumFractionDigits: 3
        }).format(value) + ' DT';

    // 1. ÉVOLUTION FINANCIÈRE

    const evolutionCanvas = document.getElementById(
        'financialEvolutionChart'
    );

    if (evolutionCanvas) {

        new Chart(evolutionCanvas, {
            type: 'line',

            data: {
                labels: data.labels,

                datasets: [
                    {
                        label: 'Revenus',
                        data: data.revenus,
                        borderColor: green,
                        backgroundColor: 'rgba(78,106,36,0.10)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3
                    },
                    {
                        label: 'Dépenses',
                        data: data.depenses,
                        borderColor: red,
                        backgroundColor: 'rgba(178,59,58,0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                context.dataset.label + ' : ' +
                                moneyFormat(context.parsed.y)
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // 2. RÉPARTITION DES DÉPENSES

    const categoryCanvas = document.getElementById('categoryChart');

    if (categoryCanvas) {

        new Chart(categoryCanvas, {
            type: 'doughnut',

            data: {
                labels: data.categories.labels,

                datasets: [{
                    data: data.categories.values,

                    backgroundColor: [
                        '#4E6A24',
                        '#1B4079',
                        '#8065A8',
                        '#D69B36',
                        '#B23B3A',
                        '#71969B',
                        '#9A9A7B',
                        '#536D91'
                    ],

                    borderWidth: 3,
                    borderColor: '#FFFFFF'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                context.label + ' : ' +
                                moneyFormat(context.parsed)
                        }
                    }
                }
            }
        });
    }

    // 3. UN CERCLE POUR CHAQUE BUDGET

    document.querySelectorAll('.budget-circle').forEach(canvas => {

        const progress = Number(canvas.dataset.progress);
        const color = canvas.dataset.color;

        new Chart(canvas, {
            type: 'doughnut',

            data: {
                datasets: [{
                    data: [
                        progress,
                        Math.max(0, 100 - progress)
                    ],

                    backgroundColor: [
                        color,
                        '#E7E8E0'
                    ],

                    borderWidth: 0,
                    hoverOffset: 0
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '78%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: false
                    }
                }
            }
        });

    });

    // 4. PRÉVISION DES DÉPENSES

    const forecastCanvas = document.getElementById('forecastChart');

    if (forecastCanvas) {

        new Chart(forecastCanvas, {
            type: 'line',

            data: {
                labels: data.previsions.labels,

                datasets: [
                    {
                        label: 'Dépenses observées',
                        data: data.previsions.historique,
                        borderColor: green,
                        backgroundColor: 'rgba(78,106,36,0.10)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 3
                    },
                    {
                        label: 'Prévision',
                        data: data.previsions.future,
                        borderColor: purple,
                        borderDash: [7, 5],
                        pointRadius: 6,
                        pointBackgroundColor: purple,
                        tension: 0.3,
                        borderWidth: 3
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom'
                    },

                    tooltip: {
                        callbacks: {
                            label: context =>
                                context.dataset.label + ' : ' +
                                moneyFormat(context.parsed.y)
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

});
</script>


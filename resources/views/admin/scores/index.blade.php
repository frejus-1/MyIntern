@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-3">
                <!-- Icône avec conteneur stylisé (Indigo/Violet pour les Résultats) -->
                <div class="d-flex align-items-center justify-content-center rounded-3"
                    style="width: 48px; height: 48px; background-color: rgba(99, 102, 241, 0.1);">
                    <!-- SVG Direct au lieu de la classe bi -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#6366f1" class="bi bi-target"
                        viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                        <path d="M8 13A5 5 0 1 1 8 3a5 5 0 0 1 0 10m0 1A6 6 0 1 0 8 2a6 6 0 0 0 0 12" />
                        <path d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6m0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8" />
                        <path d="M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0" />
                    </svg>
                </div>

                <!-- Titre et Sous-titre -->
                <div>
                    <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Résultats des Évaluations</h2>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-graph-up-arrow me-1 opacity-50"></i>
                        Suivez les performances académiques des stagiaires en temps réel.
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white p-2 px-3 rounded-pill border shadow-sm d-flex align-items-center">
            <i data-lucide="award" class="text-warning me-2" size="18"></i>
            <span class="fw-bold small text-secondary">Moyenne Générale : </span>
            <span class="ms-1 fw-bold text-primary">{{ number_format($scores->avg('score'), 1) }}%</span>
        </div>
    </div>

    <!-- Section Graphique Statistique -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 24px;">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                        <i data-lucide="bar-chart-3" class="text-primary" size="20"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Courbe des Performances</h5>
                        <p class="text-muted small mb-0">Visualisation comparative des scores par stagiaire</p>
                    </div>
                </div>
                <div style="height: 320px; width: 100%;">
                    <canvas id="scoreChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Tableau -->
    <div id="qcm-section" class="ajax-section card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
        <div id="qcm-table" class="ajax-table table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold text-uppercase small">Stagiaire</th>
                        <th class="ps-4 py-3 text-muted fw-semibold text-uppercase small">Niveau</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small">Progression</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Score Final</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($scores as $score)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 38px; height: 38px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($score->user->stagiaire->prenom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $score->user->stagiaire->nom }}
                                            {{ $score->user->stagiaire->prenom }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $score->user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="ps-4">
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $score->user->stagiaire->niveau }}</div>
                            </td>
                            <td style="min-width: 200px;">
                                <div class="progress" style="height: 8px; background-color: #f1f5f9; border-radius: 10px;">
                                    <div class="progress-bar rounded-pill {{ $score->score >= 70 ? 'bg-success' : ($score->score >= 40 ? 'bg-warning' : 'bg-danger') }}"
                                        role="progressbar"
                                        style="width: {{ $score->score }}%; transition: width 1s ease-in-out;">
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span
                                    class="badge rounded-pill px-3 py-2 
                                    {{ $score->score >= 70 ? 'bg-success text-success' : ($score->score >= 40 ? 'bg-warning text-warning' : 'bg-danger text-danger') }} bg-opacity-10"
                                    style="font-size: 0.85rem; font-weight: 700;">
                                    {{ $score->score }} %
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <i data-lucide="clipboard-list" size="48" class="text-muted opacity-25 mb-3"></i>
                                <p class="text-muted">Aucun score enregistré pour le moment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <!-- Pagination Moderne -->
            <div class="d-flex justify-content-between align-items-center mt-4 px-4 pb-4">
                <div class="text-muted small">
                </div>
                <div class="modern-pagination-wrapper">
                    {{ $scores->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('scoreChart');
            if (canvas) {
                const ctx = canvas.getContext('2d');

                const labels = {!! json_encode(
                    $allScores->map(fn($s) => $s->user->stagiaire->prenom . ' (' . $s->user->stagiaire->niveau . ')'),
                ) !!};
                const dataScores = {!! json_encode($allScores->pluck('score')) !!};

                // Liste de couleurs modernes (SaaS Style)
                const modernColors = [
                    'rgba(79, 70, 229, 0.6)', // Indigo
                    'rgba(16, 185, 129, 0.6)', // Emeraude
                    'rgba(245, 158, 11, 0.6)', // Ambre
                    'rgba(239, 68, 68, 0.6)', // Rouge
                    'rgba(59, 130, 246, 0.6)', // Bleu
                    'rgba(139, 92, 246, 0.6)', // Violet
                    'rgba(236, 72, 153, 0.6)', // Rose
                    'rgba(20, 184, 166, 0.6)' // Turquoise
                ];

                // On génère un tableau de couleurs de la même taille que les données
                const backgroundColors = dataScores.map((_, index) => modernColors[index % modernColors.length]);
                const borderColors = backgroundColors.map(color => color.replace('0.6', '1'));

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Score Final (%)',
                            data: dataScores,
                            backgroundColor: backgroundColors, // Application des couleurs multiples
                            borderColor: borderColors, // Bordures assorties
                            borderWidth: 1,
                            borderRadius: 8, // Des barres bien arrondies pour le look moderne
                            barThickness: 40 // Largeur des bandes
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: value => value + '%'
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush

@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4">
                <i data-lucide="archive" size="32"></i>
            </div>
            <div>
                <h2 class="fw-bold text-dark mb-0">Mon archive</h2>
                <p class="text-muted mb-0">Consultez l'historique de vos activités et présences.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" id="rapports-section">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 24px;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i data-lucide="file-text" class="text-primary"></i>
                            <h5 class="fw-bold mb-0">Mes rapports</h5>
                        </div>

                        <div class="table-responsive" id="rapports-table">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr class="small text-muted text-uppercase">
                                        <th class="border-0 px-3">Date</th>
                                        <th class="border-0">Contenu</th>
                                        <th class="border-0">Fichier</th>
                                        <th class="border-0 text-end px-3">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rapports as $r)
                                        <tr>
                                            <td class="px-3 fw-semibold text-dark" style="font-size: 0.9rem;">
                                                {{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}
                                            </td>

                                            {{-- CONTENU --}}
                                            <td>
                                                @if ($r->contenu)
                                                    <a href="{{ route('rapport.show', $r->id) }}"
                                                        class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">

                                                        <i data-lucide="eye" size="14"></i>
                                                        Voir texte
                                                    </a>
                                                @else
                                                    <span class="text-muted">--</span>
                                                @endif
                                            </td>

                                            {{-- FICHIER --}}
                                            <td>
                                                @if ($r->fichier)
                                                    <a href="{{ asset('storage/' . $r->fichier) }}" target="_blank"
                                                        class="btn btn-sm btn-light border rounded-pill d-inline-flex align-items-center gap-1">
                                                        <i data-lucide="eye" size="14"></i> PDF
                                                    </a>
                                                @else
                                                    <span class="text-muted">--</span>
                                                @endif
                                            </td>

                                            {{-- STATUT --}}
                                            <td class="text-end px-3">
                                                @php
                                                    $statusClasses = [
                                                        'validé' => 'bg-success text-white',
                                                        'rejeté' => 'bg-danger text-white',
                                                        'en_attente' => 'bg-warning text-dark',
                                                    ];
                                                    $badgeClass =
                                                        $statusClasses[$r->statut] ?? 'bg-secondary text-white';
                                                @endphp

                                                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                                                    {{ $r->statut }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                Aucun rapport soumis.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div
                                class="d-flex justify-content-between align-items-center mt-4 p-3 bg-white rounded-4 shadow-sm">

                                <div class="text-muted small">
                                    Page {{ $rapports->currentPage() }} / {{ $presences->lastPage() }}
                                </div>

                                <div>
                                    {{ $rapports->links() }}
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" id="presences-section">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 24px;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i data-lucide="map-pin" class="text-success"></i>
                            <h5 class="fw-bold mb-0">Mes présences</h5>
                        </div>

                        <div class="table-responsive" id="presences-table">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr class="small text-muted text-uppercase">
                                        <th class="border-0 px-3">Date</th>
                                        <th class="border-0 text-center">Arrivée</th>
                                        <th class="border-0 text-center">Départ</th>
                                        <th class="border-0 text-end px-3">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($presences as $p)
                                        <tr>
                                            <td class="px-3 fw-semibold text-dark" style="font-size: 0.9rem;">
                                                {{ \Carbon\Carbon::parse($p->date)->format('d/m/Y') }}
                                            </td>

                                            {{-- ARRIVÉE --}}
                                            <td class="text-center text-muted small">
                                                {{ $p->heure_arrivee ? \Carbon\Carbon::parse($p->heure_arrivee)->format('H:i') : '--:--' }}
                                            </td>

                                            {{-- DÉPART --}}
                                            <td class="text-center text-muted small">
                                                {{ $p->heure_depart ? \Carbon\Carbon::parse($p->heure_depart)->format('H:i') : '--:--' }}
                                            </td>

                                            {{-- STATUT --}}
                                            <td class="text-end px-3">
                                                @if ($p->heure_arrivee)
                                                    @php
                                                        $heureArrivee = \Carbon\Carbon::parse($p->heure_arrivee);
                                                        $heureLimite = \Carbon\Carbon::createFromTime(9, 0);
                                                        $enRetard = $heureArrivee->gt($heureLimite);
                                                    @endphp

                                                    <span
                                                        class="badge {{ $enRetard ? 'bg-warning text-dark' : 'bg-success' }} rounded-pill px-3 py-2">
                                                        {{ $enRetard ? 'Retard' : "À l'heure" }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger rounded-pill px-3 py-2">Absent</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                Aucune donnée de présence.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div
                                class="d-flex justify-content-between align-items-center mt-4 p-3 bg-white rounded-4 shadow-sm">

                                <div class="text-muted small">
                                    Page {{ $presences->currentPage() }} / {{ $presences->lastPage() }}
                                </div>

                                <div>
                                    {{ $presences->links() }}
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* Effet Soft Badge (Fond transparent, texte coloré) */
        .bg-soft-success {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }

        .table thead th {
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 12px 10px;
        }

        .table tbody td {
            padding: 15px 10px;
        }

        .card {
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>
<script>
/* =========================
   FONCTION RECHARGER ICONES
========================= */
function reloadIcons() {
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }
}

/* =========================
   PAGINATION RAPPORTS
========================= */
$(document).on('click', '#rapports-section .pagination a', function(e) {
    e.preventDefault();

    let url = $(this).attr('href');

    $.ajax({
        url: url,
        type: "GET",
        success: function(data) {

            let newRapports = $(data).find('#rapports-table').html();
            $('#rapports-table').html(newRapports);

            // 🔥 recharge icônes
            reloadIcons();
        },
        error: function() {
            alert("Erreur lors du chargement des rapports.");
        }
    });
});


/* =========================
   PAGINATION PRESENCES
========================= */
$(document).on('click', '#presences-section .pagination a', function(e) {
    e.preventDefault();

    let url = $(this).attr('href');

    $.ajax({
        url: url,
        type: "GET",
        success: function(data) {

            let newPresences = $(data).find('#presences-table').html();
            $('#presences-table').html(newPresences);

            // 🔥 recharge icônes
            reloadIcons();
        },
        error: function() {
            alert("Erreur lors du chargement des présences.");
        }
    });
});
</script>
@endsection

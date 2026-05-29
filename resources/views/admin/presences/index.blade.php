@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 d-flex align-items-center justify-content-center rounded-3"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-geo-alt-fill text-warning fs-3"></i>
                </div>

                <div>
                    <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Registre des Présences</h2>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-clock-history me-1 opacity-50"></i>
                        @if (request()->routeIs('admin.presences'))
                            Pointages effectués aujourd'hui par les stagiaires.
                        @else
                            Historique complet des pointages passés.
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Compteur dynamique --}}
        <div class="d-flex gap-2">
            <div class="bg-white p-2 px-3 rounded-pill border shadow-sm d-flex align-items-center">
                <i class="bi bi-people text-primary me-2"></i>
                <span class="fw-bold small text-dark">
                    {{ $presences->total() }} au total sur cette vue
                </span>
            </div>
        </div>
    </div>

    <div id="presences-section" class="card border-0 shadow-sm ajax-section" style="border-radius: 24px; overflow: hidden;">
        @if ($presences->isNotEmpty())
            <div id="presences-table" class="table-responsive ajax-table">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-semibold text-uppercase small">Stagiaire</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Date</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Arrivée</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Départ</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($presences as $presence)
                            @php
                                $stagiaire = $presence->user?->stagiaire;
                                $initiale = $stagiaire ? strtoupper(substr($stagiaire->prenom, 0, 1)) : 'U';
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                            style="width: 35px; height: 35px;">
                                            {{ $initiale }}
                                        </div>
                                        <span class="fw-bold text-dark">
                                            @if ($stagiaire)
                                                {{ $stagiaire->prenom }} {{ $stagiaire->nom }}
                                            @else
                                                <span class="text-muted fw-normal">Utilisateur inconnu</span>
                                            @endif

                                            @if ($presence->user?->trashed())
                                                <small class="badge bg-secondary ms-1"
                                                    style="font-size: 0.6rem;">Archivé</small>
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td class="text-center text-muted">
                                    {{ $presence->date?->translatedFormat('d M Y') ?? 'N/A' }}
                                </td>

                                <td class="text-center">
                                    @if ($presence->heure_arrivee)
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            {{ $presence->heure_arrivee->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">--:--</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($presence->heure_depart)
                                        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                                            {{ $presence->heure_depart->format('H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">--:--</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($presence->heure_arrivee)
                                        @if ($presence->heure_arrivee->format('H:i') <= '09:00')
                                            <span
                                                class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                                À l'heure
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                                En retard
                                            </span>
                                        @endif
                                    @else
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Absent</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center py-4">
                    {{ $presences->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="bg-light d-inline-flex p-4 rounded-circle mb-3">
                    <i class="bi bi-person-x text-muted fs-1"></i>
                </div>
                <p class="text-muted fw-medium">Aucun pointage enregistré pour cette période.</p>
            </div>
        @endif
    </div>
@endsection

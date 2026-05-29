@extends('admin.layout')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4 border-0 mb-4">
            <div class="d-flex align-items-center gap-2">
                <i data-lucide="check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-4 border-0 mb-4">
            <div class="d-flex align-items-center gap-2">
                <i data-lucide="x-circle"></i>
                <span>{{ session('error') }}</span>
            </div>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-4">
                    <i class="bi bi-archive-fill text-primary fs-2"></i>
                </div>
                <div>
                    <h2 class="fw-bold text-dark mb-1">Archive Système</h2>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Gérez les éléments supprimés et l'historique d'activité.
                    </p>
                </div>
            </div>
        </div>

        {{-- TABS MODERNES --}}
        <div class="bg-white p-2 rounded-4 shadow-sm mb-4 d-inline-flex border">
            <ul class="nav nav-pills gap-2" id="archiveTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-3 d-flex align-items-center gap-2" id="stagiaires-tab"
                        data-bs-toggle="tab" data-bs-target="#stagiaires" type="button" role="tab"
                        aria-controls="stagiaires" aria-selected="true">
                        <i data-lucide="users" size="18"></i> Stagiaires
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 d-flex align-items-center gap-2" id="rapports-tab"
                        data-bs-toggle="tab" data-bs-target="#rapports" type="button" role="tab"
                        aria-controls="rapports" aria-selected="false">
                        <i data-lucide="file-text" size="18"></i> Rapports
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-3 d-flex align-items-center gap-2" id="presences-tab"
                        data-bs-toggle="tab" data-bs-target="#presences" type="button" role="tab"
                        aria-controls="presences" aria-selected="false">
                        <i data-lucide="calendar-check" size="18"></i> Présences
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content mt-2">
            {{-- 👥 STAGIAIRES --}}
            <div class="tab-pane fade show active" id="stagiaires">
                <div class="row g-3">
                    @forelse($stagiaires as $u)
                        <div class="col-md-6 col-xl-4">
                            <div class="card border-0 shadow-sm h-100 transition-hover" style="border-radius: 20px;">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 45px; height: 45px;">
                                            <span
                                                class="fw-bold">{{ strtoupper(substr($u->stagiaire->prenom, 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $u->stagiaire->nom }}
                                                {{ $u->stagiaire->prenom }}</h6>
                                            <span
                                                class="badge bg-danger bg-opacity-10 text-danger border-0 small px-2">Supprimé</span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <form method="POST" action="{{ route('admin.archive.restore.user', $u->id) }}"
                                            class="flex-grow-1">
                                            @csrf
                                            <button
                                                class="btn btn-light-success w-100 rounded-3 btn-sm fw-bold border-0 py-2">
                                                <i data-lucide="rotate-ccw" size="14" class="me-1"></i> Restaurer
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.archive.forceDelete.user', $u->id) }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-light-danger rounded-3 btn-sm py-2 px-3 border-0">
                                                <i data-lucide="trash-2" size="16"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i data-lucide="info" size="40" class="text-muted mb-2"></i>
                            <p class="text-muted">Aucun stagiaire archivé pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- 📝 RAPPORTS --}}
            <div class="tab-pane fade" id="rapports">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-muted small fw-bold">DATE DU RAPPORT</th>
                                    <th class="border-0 text-muted small fw-bold">STAGIAIRE</th>
                                    <th class="border-0 text-muted small fw-bold">NIVEAU</th>
                                    <th class="border-0 text-muted small fw-bold text-end pe-4">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rapports as $r)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <i data-lucide="file-warning" class="text-warning" size="18"></i>
                                                <span
                                                    class="fw-bold">{{ \Carbon\Carbon::parse($r->date)->format('d M Y') }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $r->user->stagiaire->nom ?? 'N/A' }}
                                            {{ $r->user->stagiaire->prenom ?? 'N/A' }}</td>
                                        <td>{{ $r->user?->stagiaire?->niveau ?? 'N/A' }}</td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                <form method="POST"
                                                    action="{{ route('admin.archive.restore.rapport', $r->id) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-success btn-sm btn-confirm-restore">
                                                        <i data-lucide="rotate-ccw"></i> Restaurer
                                                    </button>
                                                </form>
                                                <form method="POST"
                                                    action="{{ route('admin.archive.forceDelete.rapport', $r->id) }}">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm btn-confirm-delete">
                                                        <i data-lucide="trash-2"></i> Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-5 text-muted">
                                            <i data-lucide="file-x" size="24" class="me-2"></i> Aucun rapport
                                            supprimé.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 📍 ARCHIVES PRESENCES --}}
            <div class="tab-pane fade show active" id="presences">
                <div class="row g-3">
                    @forelse ($presences as $p)
                        @php
                            // Centralisation des données stagiaire avec la sécurité du Eager Loading
                            $stagiaire = $p->user?->stagiaire;
                            $isUserTrashed = $p->user?->trashed();

                            // Formater proprement les heures si elles existent (géré idéalement par le cast du modèle)
                            $arrivee = $p->heure_arrivee
                                ? ($p->heure_arrivee instanceof \Carbon\Carbon
                                    ? $p->heure_arrivee
                                    : \Carbon\Carbon::parse($p->heure_arrivee))
                                : null;
                            $depart = $p->heure_depart
                                ? ($p->heure_depart instanceof \Carbon\Carbon
                                    ? $p->heure_depart
                                    : \Carbon\Carbon::parse($p->heure_depart))
                                : null;
                            $datePresence = $p->date
                                ? ($p->date instanceof \Carbon\Carbon
                                    ? $p->date
                                    : \Carbon\Carbon::parse($p->date))
                                : null;
                        @endphp

                        <div class="col-md-6 col-lg-4">
                            <div
                                class="p-3 bg-white border rounded-4 d-flex flex-column justify-content-between h-100 shadow-sm position-relative">

                                {{-- En-tête de la carte : Infos Stagiaire & Date --}}
                                <div class="d-flex align-items-start gap-3 mb-3">
                                    <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0">
                                        <i class="bi bi-calendar3 fs-5"></i>
                                    </div>

                                    <div class="d-flex flex-column min-w-0">
                                        {{-- Date de la présence --}}
                                        <span class="fw-bold text-dark">
                                            {{ $datePresence ? $datePresence->translatedFormat('d M Y') : 'Date inconnue' }}
                                        </span>

                                        {{-- Nom du stagiaire --}}
                                        <small class="text-muted text-truncate text-capitalize">
                                            @if ($stagiaire)
                                                {{ $stagiaire->prenom }} {{ $stagiaire->nom }}
                                            @elseif($p->user)
                                                {{ $p->user->name }}
                                            @else
                                                <span class="text-danger fw-medium">Compte introuvable</span>
                                            @endif
                                        </small>

                                        {{-- Badge Archivé si le compte est désactivé/supprimé --}}
                                        @if ($isUserTrashed)
                                            <span
                                                class="badge bg-secondary bg-opacity-10 text-secondary align-self-start mt-1"
                                                style="font-size: 10px;">
                                                Stagiaire Archivé
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Corps de la carte : Heures de pointage réelles --}}
                                <div class="bg-light p-2 rounded-3 d-flex justify-content-around text-center mb-3">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 11px;">Arrivée</small>
                                        <span class="fw-semibold small text-dark">
                                            {{ $arrivee ? $arrivee->format('H:i') : '--:--' }}
                                        </span>
                                    </div>
                                    <div class="border-start opacity-50"></div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 11px;">Départ</small>
                                        <span class="fw-semibold small text-dark">
                                            {{ $depart ? $depart->format('H:i') : '--:--' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Pied de la carte : Statut final du jour --}}
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                    <span class="text-muted" style="font-size: 11px;">
                                        @if ($p->created_at)
                                            Enregistré à {{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }}
                                        @endif
                                    </span>

                                    {{-- Évaluation du statut (Retard / À l'heure / Absent) --}}
                                    @if ($arrivee)
                                        @if ($arrivee->format('H:i') <= '09:00')
                                            <span
                                                class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small">
                                                À l'heure
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1 small">
                                                En retard
                                            </span>
                                        @endif
                                    @else
                                        <span
                                            class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 small">
                                            Absent
                                        </span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @empty
                        {{-- Section si vide : visible et claire --}}
                        <div class="col-12 text-center p-5 bg-light rounded-4 border border-dashed">
                            <i class="bi bi-folder2-open fs-1 text-muted"></i>
                            <p class="mt-2 text-muted mb-0">Aucun historique de présence disponible dans les archives.</p>
                        </div>
                    @endforelse

                    {{-- Pagination globale --}}
                    @if ($presences->hasPages())
                        <div class="col-12 d-flex justify-content-center mt-4">
                            {{ $presences->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <style>
            /* Effet moderne au survol */
            .transition-hover {
                transition: all 0.3s ease;
            }

            .transition-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
            }

            /* Boutons personnalisés "Light" */
            .btn-light-success {
                background-color: #dcfce7;
                color: #15803d;
            }

            .btn-light-success:hover {
                background-color: #16a34a;
                color: white;
            }

            .btn-light-danger {
                background-color: #fee2e2;
                color: #b91c1c;
            }

            .btn-light-danger:hover {
                background-color: #dc2626;
                color: white;
            }

            /* Tabs actives */
            .nav-pills .nav-link.active {
                background-color: #4f46e5 !important;
                /* Indigo moderne */
                box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            }

            .nav-pills .nav-link {
                color: #64748b;
                font-weight: 600;
            }
        </style>
    @endsection

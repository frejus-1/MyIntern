@extends('admin.layout')

@section('content')
    @if (session('rapport_success'))
        <div
            class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4 d-flex align-items-center gap-2">
            <i data-lucide="check-circle"></i>
            <span>{{ session('rapport_success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('delete_error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4 d-flex align-items-center gap-2">
            <i data-lucide="alert-circle"></i>
            <span>{{ session('delete_error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-3">
                <!-- Icône avec conteneur stylisé -->
                <div class="bg-success bg-opacity-10 d-flex align-items-center justify-content-center rounded-3"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-file-earmark-check-fill text-success fs-3"></i>
                </div>

                <!-- Titre et Sous-titre -->
                <div>
                    <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Rapports Journaliers</h2>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-info-circle-fill me-1 opacity-50"></i>
                        Consultez les activités quotidiennes soumises par les stagiaires.
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white p-2 px-3 rounded-pill border shadow-sm">
            <i data-lucide="file-check" class="text-success me-1" size="18"></i>
            <span class="fw-bold small text-dark">{{ $rapports->count() }} Rapports total</span>
        </div>
    </div>

    <div id="rapports-section" class="ajax-section card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
        <div id="rapports-table" class=" ajax-table table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold text-uppercase small">Stagiaire</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small">Date de soumission</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small">Niveau</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small">État</th>
                        <th class="py-3 text-muted fw-semibold text-uppercase small text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rapports as $rapport)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 35px; height: 35px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($rapport->user->stagiaire->prenom, 0, 1)) }}
                                    </div>
                                    <span class="fw-bold text-dark">{{ $rapport->user->stagiaire->prenom }}
                                        {{ $rapport->user->stagiaire->nom }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 text-muted">
                                    <i data-lucide="calendar" size="14"></i>
                                    <span
                                        class="small">{{ \Carbon\Carbon::parse($rapport->date)->translatedFormat('d F Y') }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">{{ $rapport->user->stagiaire->niveau }}</span>
                            </td>
                            <td>
                                @php
                                    $badgeClass = 'bg-info text-info';
                                    if ($rapport->statut == 'validé') {
                                        $badgeClass = 'bg-success text-success';
                                    }
                                    if ($rapport->statut == 'en attente') {
                                        $badgeClass = 'bg-warning text-warning';
                                    }
                                @endphp
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }} bg-opacity-10 text-capitalize"
                                    style="font-weight: 600;">
                                    {{ $rapport->statut }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.rapports.show', $rapport->id) }}"
                                        class="btn btn-sm btn-primary rounded-3 px-3 d-flex align-items-center gap-2 shadow-sm transition-all">
                                        <i data-lucide="eye" size="14"></i>
                                        Lire le rapport
                                    </a>

                                    <form method="POST" action="{{ route('admin.rapports.delete', $rapport->id) }}"
                                        class="delete-form d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                            class="btn btn-sm btn-danger rounded-3 px-3 d-flex align-items-center gap-2 shadow-sm delete-btn">
                                            <i data-lucide="trash-2" size="14"></i>
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-5">
                <div class="modern-pagination-wrapper">
                    {{ $rapports->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @if ($rapports->isEmpty())
        <div class="text-center py-5 card border-0 shadow-sm mt-3" style="border-radius: 24px;">
            <i data-lucide="folder-open" size="48" class="text-muted opacity-25 mb-3"></i>
            <p class="text-muted fw-medium">Aucun rapport n'a été déposé pour le moment.</p>
        </div>
    @endif

    <style>
        .transition-all {
            transition: all 0.2s ease-in-out;
        }

        .transition-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.2) !important;
        }
    </style>
@endsection

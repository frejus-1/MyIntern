@extends('admin.layout')

@section('content')
    @if (session('inscription_success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
            <i data-lucide="check-circle"></i>
            <span class="fw-bold">{{ session('inscription_success') }}</span>
        </div>
    @endif

    @if (session('inscription_error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
            <i data-lucide="alert-circle"></i>
            <span class="fw-bold">{{ session('inscription_error') }}</span>
        </div>
    @endif

    @if (session('delete_success'))
        <div
            class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-4 d-flex align-items-center gap-2">
            <i data-lucide="check-circle"></i>
            <span>{{ session('delete_success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('delete_error'))
        <div
            class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-4 d-flex align-items-center gap-2">
            <i data-lucide="alert-circle"></i>
            <span>{{ session('delete_error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center rounded-3"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-people-fill text-primary fs-3"></i>
                </div>

                <div>
                    <h2 class="fw-bold text-dark mb-0" style="letter-spacing: -0.5px;">Gestion des Inscriptions</h2>
                    <p class="text-muted small mb-0">
                        <i class="bi bi-shield-check me-1 opacity-50"></i>
                        Validez ou suspendez les accès des stagiaires triés par niveau.
                    </p>
                </div>
            </div>
        </div>
        <div class="badge bg-primary px-3 py-2 rounded-pill d-inline-flex align-items-center">
            <i class="bi bi-people-fill me-2"></i>
            <span>{{ $stagiaires->count() }} Stagiaires au total</span>
        </div>
    </div>

    {{-- SÉPARATION ET AFFICHAGE PAR NIVEAU --}}
    @forelse ($stagiaires->groupBy('stagiaire.niveau') as $niveau => $groupeStagiaires)
        {{-- Titre du Niveau (Ex: Niveau 1, Niveau BAC+2, etc.) --}}
        <div class="d-flex align-items-center gap-2 mb-3 mt-4">
            <span class="badge bg-dark px-3 py-2 rounded-3 fs-6">
                {{ $niveau ?: 'Niveau Non Défini' }}
            </span>
            <span class="text-muted small">({{ $groupeStagiaires->count() }} stagiaire(s))</span>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: white;">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted fw-semibold text-uppercase" style="font-size: 0.75rem;">
                                Stagiaire</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase" style="font-size: 0.75rem;">Email</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase" style="font-size: 0.75rem;">Numéro</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase" style="font-size: 0.75rem;">Statut</th>
                            <th class="py-3 text-muted fw-semibold text-uppercase text-center" style="font-size: 0.75rem;">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupeStagiaires as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                            style="width: 38px; height: 38px; font-size: 0.85rem;">
                                            {{ strtoupper(substr($user->stagiaire->nom ?? 'U', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">
                                                {{ $user->stagiaire->nom }} {{ $user->stagiaire->prenom }}
                                            </div>
                                            <div class="text-muted small">Inscrit le
                                                {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $user->email }}</span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $user->stagiaire->number_phone }}</span>
                                </td>
                                <td>
                                    @if ($user->stagiaire->statut == 'actif')
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            <i data-lucide="check-circle" size="12" class="me-1"></i> Actif
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                            <i data-lucide="clock" size="12" class="me-1"></i> En attente
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        @if ($user->stagiaire->statut != 'actif')
                                            <form method="POST"
                                                action="{{ route('admin.inscriptions.activer', $user->id) }}">
                                                @csrf
                                                <input type="hidden" name="flash_scope" value="inscription">
                                                <button
                                                    class="btn btn-sm btn-success rounded-3 px-3 d-flex align-items-center gap-1 shadow-sm">
                                                    <i data-lucide="user-check" size="14"></i> Activer
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                action="{{ route('admin.inscriptions.desactiver', $user->id) }}">
                                                @csrf
                                                <input type="hidden" name="flash_scope" value="inscription">
                                                <button
                                                    class="btn btn-sm btn-outline-danger rounded-3 px-3 d-flex align-items-center gap-1">
                                                    <i data-lucide="user-x" size="14"></i> Désactiver
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.inscriptions.delete', $user->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm btn-danger rounded-3 px-3 d-flex align-items-center gap-1 shadow-sm btn-confirm-delete">
                                                <i data-lucide="trash-2" size="14"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @empty
        <div class="text-center py-5">
            <i data-lucide="users-2" size="48" class="text-muted opacity-25 mb-3"></i>
            <p class="text-muted">Aucun stagiaire enregistré pour le moment.</p>
        </div>
    @endforelse

@endsection

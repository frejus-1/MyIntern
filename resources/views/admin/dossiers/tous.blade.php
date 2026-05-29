@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-800 text-dark mb-1"><i class="bi bi-folder2-open me-2"></i>Tous les Dossiers</h3>
                <p class="text-muted"><i class="bi bi-info-circle me-1"></i>Liste globale de toutes les inscriptions reçues.</p>
            </div>
            <div class="badge bg-primary px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-collection me-1"></i>{{ $stagiaires->total() }} au total</div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3"><i class="bi bi-person-badge me-1"></i>Stagiaire</th>
                            <th><i class="bi bi-envelope me-1"></i>Email</th>
                            <th><i class="bi bi-patch-check me-1"></i>Statut</th>
                            <th><i class="bi bi-calendar-event me-1"></i>Date d'inscription</th>
                            <th class="text-end pe-4"><i class="bi bi-info-circle me-1"></i>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm"
                                            style="width: 38px; height: 38px;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <span class="fw-600"><i class="bi bi-person me-1 text-primary"></i>{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-muted"><i class="bi bi-envelope-at me-1"></i>{{ $user->email }}</td>
                                <td>
                                    @php
                                        $status = $user->stagiaire->statut ?? 'en attente';
                                        $badgeClass =
                                            [
                                                'en attente' => 'bg-warning text-dark',
                                                'accepter' => 'bg-success',
                                                'rejeter' => 'bg-danger',
                                            ][$status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3">
                                        @if($status === 'accepter')
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                        @elseif($status === 'rejeter')
                                            <i class="bi bi-x-circle-fill me-1"></i>
                                        @else
                                            <i class="bi bi-hourglass-split me-1"></i>
                                        @endif
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="text-muted small"><i class="bi bi-clock me-1"></i>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.inscriptions.show', [$user->id, 'from' => 'attente'])}}"
                                        class="btn btn-light btn-sm rounded-3">
                                        <i class="bi bi-eye me-1"></i> Voir le dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-emoji-frown me-2"></i>Aucun dossier enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top modern-pagination-wrapper">
                {{ $stagiaires->links() }}
            </div>
        </div>
    </div>
@endsection

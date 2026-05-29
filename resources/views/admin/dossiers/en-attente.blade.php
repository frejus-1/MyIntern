@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h3 class="fw-800 text-dark"><i class="bi bi-hourglass-split me-2"></i>Dossiers en Attente</h3>
            <p class="text-muted"><i class="bi bi-info-circle me-1"></i>Consultez et validez les nouvelles candidatures.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4"><i class="bi bi-person-circle me-1"></i>Candidat</th>
                            <th><i class="bi bi-envelope me-1"></i>Email</th>
                            <th><i class="bi bi-calendar-event me-1"></i>Date de soumission</th>
                            <th class="text-end pe-4"><i class="bi bi-gear-wide-connected me-1"></i>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-600 text-dark"><i class="bi bi-person-badge me-1 text-primary"></i>{{ $user->name }}</span>
                                </td>
                                <td><i class="bi bi-envelope-at me-1 text-secondary"></i>{{ $user->email }}</td>
                                <td class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>{{ $user->created_at->translatedFormat('d F Y') }}
                                    ({{ $user->created_at->locale('fr')->diffForHumans() }})
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.inscriptions.show',[$user->id, 'from' => 'attente']) }}"
                                        class="btn btn-primary btn-sm rounded-pill px-4">
                                        <i class="bi bi-folder2-open pe-1"></i> Examiner le dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5"><i class="bi bi-emoji-frown me-2"></i>Aucun nouveau dossier à examiner.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

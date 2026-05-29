@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h3 class="fw-800 text-dark mb-1 text-success"><i class="bi bi-folder-check-fill me-2"></i>Dossiers Acceptés</h3>
            <p class="text-muted">Liste des stagiaires dont le dossier a été validé.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4"><i class="bi bi-person-badge-fill me-1"></i>Stagiaire</th>
                            <th><i class="bi bi-envelope me-1"></i>Email</th>
                            <th><i class="bi bi-check-circle me-1"></i>Statut actuel</th>
                            <th class="text-end pe-4"><i class="bi bi-list-check me-1"></i>Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4 fw-600">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-success px-3 rounded-pill"><i class="bi bi-check2-circle me-1"></i>Dossier Validé</span></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.inscriptions.show', $user->id) }}"
                                        class="btn btn-outline-primary btn-sm rounded-3">
                                        <i class="bi bi-person-lines-fill me-1"></i>Profil
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5"><i class="bi bi-emoji-frown me-2"></i>Aucun stagiaire n'a encore été accepté.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $stagiaires->links() }}</div>
        </div>
    </div>
@endsection

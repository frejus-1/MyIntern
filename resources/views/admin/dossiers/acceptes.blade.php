@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h3 class="fw-800 text-dark mb-1 text-success">✅ Dossiers Acceptés</h3>
            <p class="text-muted">Liste des stagiaires dont le dossier a été validé.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Stagiaire</th>
                            <th>Email</th>
                            <th>Statut actuel</th>
                            <th class="text-end pe-4">Détails</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4 fw-600">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-success px-3 rounded-pill">Dossier Validé</span></td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.inscriptions.show', $user->id) }}"
                                        class="btn btn-outline-primary btn-sm rounded-3">
                                        <i class="bi bi-person-lines-fill"></i> Profil
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">Aucun stagiaire n'a encore été accepté.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $stagiaires->links() }}</div>
        </div>
    </div>
@endsection

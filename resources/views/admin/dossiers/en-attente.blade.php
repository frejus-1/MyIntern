@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h3 class="fw-800 text-dark">⏳ Dossiers en Attente</h3>
            <p class="text-muted">Consultez et validez les nouvelles candidatures.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Candidat</th>
                            <th>Email</th>
                            <th>Date de soumission</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-600 text-dark">{{ $user->name }}</span>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td class="text-muted small">
                                    {{ $user->created_at->translatedFormat('d F Y') }}
                                    ({{ $user->created_at->locale('fr')->diffForHumans() }})
                                </td>
                                <td class="text-end pe-4">
                                    <!-- LE BOUTON CRUCIAL : VOIR LE DOSSIER -->
                                    <a href="{{ route('admin.inscriptions.show', $user->id) }}"
                                        class="btn btn-primary btn-sm rounded-pill px-4">
                                        <i class="bi bi-folder2-open pe-1"></i> Examiner le dossier
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">Aucun nouveau dossier à examiner.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

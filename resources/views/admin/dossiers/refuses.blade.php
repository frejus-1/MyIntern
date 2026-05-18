@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h3 class="fw-800 text-dark mb-1 text-danger">❌ Dossiers Refusés</h3>
            <p class="text-muted">Historique des candidatures rejetées.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden border-top border-danger border-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-muted">
                    <thead>
                        <tr>
                            <th class="ps-4">Stagiaire</th>
                            <th>Email</th>
                            <th>Date de refus</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4 text-dark fw-600">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="small">{{ $user->updated_at->format('d/m/Y') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.inscriptions.activer', $user->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline-success btn-sm rounded-3">Réexaminer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">La liste des refus est vide.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $stagiaires->links() }}</div>
        </div>
    </div>
@endsection

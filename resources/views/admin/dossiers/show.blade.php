@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <nav aria-label="breadcrumb" class="mb-4">
                <a href="{{ route('admin.dossiers.attente') }}"
                    class="text-decoration-none text-primary fw-bold d-flex align-items-center gap-2">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;">
                        <i class="bi bi-arrow-left"></i>
                    </div>
                    <span>Retour aux dossiers en attente</span>
                </a>
            </nav>
            <h3 class="fw-800">Examen du dossier : {{ $user->name }}</h3>
        </div>

        <div class="row">
            <!-- Informations Académiques et Profil -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-person-badge me-2 text-primary"></i>Informations du Candidat
                    </h5>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted d-block fw-semibold">Nom complet</label>
                            <p class="fs-5 fw-500 text-dark">{{ $user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block fw-semibold">Adresse Email</label>
                            <p class="text-dark">{{ $user->email }}</p>
                        </div>
                        <div class="col-12">
                            <label class="small text-muted d-block fw-semibold">École / Université</label>
                            <div class="p-3 bg-light rounded-4 border-0">
                                <i class="bi bi-building me-2 text-secondary"></i>
                                <span class="fw-bold text-dark">{{ $user->dossier->ecole ?? 'Non renseignée' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents joints -->
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-files me-2 text-primary"></i>Documents du dossier
                    </h5>
                    <div class="list-group list-group-flush">

                        {{-- 1. Curriculum Vitae --}}
                        @if ($user->stagiaire && $user->dossier->cv)
                            <a href="{{ asset('storage/' . $user->dossier->cv) }}" target="_blank"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3 border-light">
                                <span><i class="bi bi-file-earmark-pdf text-danger fs-5 me-2"></i> Curriculum Vitae
                                    (CV)</span>
                                <span class="btn btn-sm btn-light border rounded-pill px-3">Visualiser</span>
                            </a>
                        @endif

                        {{-- 2. Lettre de Motivation --}}
                        @if ($user->stagiaire && $user->dossier->lettre_motivation)
                            <a href="{{ asset('storage/' . $user->dossier->lettre_motivation) }}" target="_blank"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3 border-light">
                                <span><i class="bi bi-envelope-paper text-primary fs-5 me-2"></i> Lettre de
                                    Motivation</span>
                                <span class="btn btn-sm btn-light border rounded-pill px-3">Visualiser</span>
                            </a>
                        @endif

                        {{-- 3. Pièce d'identité --}}
                        @if ($user->stagiaire && $user->dossier->piece_identite)
                            <a href="{{ asset('storage/' . $user->dossier->piece_identite) }}" target="_blank"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3 border-light">
                                <span><i class="bi bi-card-image text-success fs-5 me-2"></i> Pièce d'identité</span>
                                <span class="btn btn-sm btn-light border rounded-pill px-3">Visualiser</span>
                            </a>
                        @endif

                        {{-- 4. Portfolio (Optionnel) --}}
                        @if ($user->stagiaire && $user->dossier->portfolio)
                            <a href="{{ asset('storage/' . $user->dossier->portfolio) }}" target="_blank"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-3 border-light">
                                <span><i class="bi bi-briefcase text-warning fs-5 me-2"></i> Portfolio / Travaux</span>
                                <span class="btn btn-sm btn-light border rounded-pill px-3">Télécharger</span>
                            </a>
                        @endif

                        @if (!$user->stagiaire->cv && !$user->dossier->lettre_motivation)
                            <p class="text-center py-4 text-muted">Aucun document n'a été trouvé pour ce candidat.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Section de Décision -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
                    <h5 class="fw-bold mb-4 text-center">Action administrative</h5>

                    <div class="d-grid gap-3">
                        <form action="{{ route('admin.inscriptions.activer', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-3 rounded-4 fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i> Accepter le stagiaire
                            </button>
                        </form>

                        <form action="{{ route('admin.inscriptions.desactiver', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 py-3 rounded-4 fw-bold">
                                <i class="bi bi-x-lg me-2"></i> Rejeter le dossier
                            </button>
                        </form>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-4">
                        <p class="small text-muted mb-0">
                            <i class="bi bi-info-circle me-1"></i> En acceptant ce dossier, le stagiaire recevra l'accès à
                            son tableau de bord de formation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('admin.layout')

@section('content')

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
            <i data-lucide="check-circle"></i>
            <span class="fw-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2">
            <i data-lucide="alert-circle"></i>
            <span class="fw-bold">{{ session('error') }}</span>
        </div>
    @endif

    <div class="mb-4 d-flex align-items-center gap-3">
        <a href="{{ route('admin.rapports') }}"
            class="btn btn-outline-secondary rounded-circle p-2 d-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px;">
            <i data-lucide="arrow-left" size="20"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Rapport d'activité</h2>
            <p class="text-muted mb-0">Détails de la soumission de <strong>{{ $rapport->user->stagiaire->prenom }}
                    {{ $rapport->user->stagiaire->nom }}</strong></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 24px;">
                <div
                    class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <span class="text-muted small fw-bold text-uppercase tracking-wider">Contenu du rapport</span>
                    <div class="badge bg-light text-dark border rounded-pill px-3 py-2">
                        <i data-lucide="calendar" size="14" class="me-1"></i>
                        {{ \Carbon\Carbon::parse($rapport->date)->translatedFormat('d F Y') }}
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="p-4 rounded-4 mb-4"
                        style="background-color: #f8fafc; border: 1px solid #e2e8f0; line-height: 1.8; color: #334155; font-size: 1.05rem;">
                        {!! nl2br(e($rapport->contenu)) !!}
                    </div>

                    @if ($rapport->fichier)
                        @php
                            $extension = pathinfo($rapport->fichier, PATHINFO_EXTENSION);
                            $isPdf = strtolower($extension) === 'pdf';
                        @endphp

                        <div class="mt-4 pt-4 border-top">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                    <i data-lucide="{{ $isPdf ? 'file-text' : 'paperclip' }}" size="18"
                                        class="text-primary"></i>
                                    {{ $isPdf ? 'Document joint (PDF)' : 'Fichier joint' }}
                                </h6>

                                <a href="{{ asset('storage/' . $rapport->fichier) }}"
                                    class="btn btn-sm btn-primary rounded-pill px-3 d-flex align-items-center gap-2 shadow-sm"
                                    download>
                                    <i data-lucide="download" size="14"></i>
                                    <span>Télécharger {{ strtoupper($extension) }}</span>
                                </a>
                            </div>

                            @if ($isPdf)
                                <div class="ratio ratio-16x9 shadow-sm rounded-4 overflow-hidden border"
                                    style="min-height: 500px; background-color: #e2e8f0;">
                                    <iframe src="{{ asset('storage/' . $rapport->fichier) }}#toolbar=0"
                                        title="Aperçu du rapport" allowfullscreen>
                                    </iframe>
                                </div>
                            @else
                                <div class="p-3 rounded-3 bg-light border text-center">
                                    <p class="text-muted mb-0 small">Prévisualisation indisponible pour ce format.</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 24px;">
                <div class="card-body p-4 text-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width: 60px; height: 60px;">
                        <i data-lucide="info" size="28"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Statut actuel</h5>
                    <div class="mt-3">
                        @if ($rapport->statut == 'en_attente')
                            <span class="badge bg-warning bg-opacity-10 text-warning px-4 py-2 rounded-pill fs-6">En
                                attente</span>
                        @elseif($rapport->statut == 'validé')
                            <span
                                class="badge bg-success bg-opacity-10 text-success px-4 py-2 rounded-pill fs-6">Validé</span>
                        @else
                            <span
                                class="badge bg-danger bg-opacity-10 text-danger px-4 py-2 rounded-pill fs-6">Rejeté</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 24px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-center">Décision administrative</h6>
                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ route('admin.rapports.valider', $rapport->id) }}">
                            @csrf
                            <button
                                class="btn btn-success w-100 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="check" size="18"></i> Valider
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.rapports.rejeter', $rapport->id) }}">
                            @csrf
                            <button
                                class="btn btn-outline-danger w-100 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="x" size="18"></i> Rejeter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .tracking-wider {
            letter-spacing: 0.05em;
        }
    </style>

@endsection

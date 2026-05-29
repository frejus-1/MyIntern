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

    {{-- Affichage des erreurs de validation (ex: motif de rejet manquant) --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i data-lucide="alert-triangle"></i>
                <span class="fw-bold">Veuillez corriger les erreurs suivantes :</span>
            </div>
            <ul class="mb-0 ps-4 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
            {{-- BLOC STATUT --}}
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

            {{-- BLOC ACTIONS OU FEEDBACK DEJA SAISI --}}
            <div class="card border-0 shadow-sm" style="border-radius: 24px;">
                <div class="card-body p-4">
                    @if ($rapport->statut == 'en_attente')
                        <h6 class="fw-bold mb-3 text-center text-dark">Décision administrative</h6>
                        <div class="d-grid gap-2">
                            {{-- Bouton qui ouvre le modal de validation --}}
                            <button type="button"
                                class="btn btn-success w-100 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-2"
                                data-bs-toggle="modal" data-bs-target="#modalValider">
                                <i data-lucide="check" size="18"></i> Valider...
                            </button>

                            {{-- Bouton qui ouvre le modal de rejet --}}
                            <button type="button"
                                class="btn btn-outline-danger w-100 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-2"
                                data-bs-toggle="modal" data-bs-target="#modalRejeter">
                                <i data-lucide="x" size="18"></i> Rejeter...
                            </button>
                        </div>
                    @else
                        {{-- Si le rapport est déjà traité, on affiche le feedback laissé --}}
                        <h6 class="fw-bold mb-2 d-flex align-items-center gap-2 text-dark">
                            <i data-lucide="message-square" size="16" class="text-muted"></i> Feedback enregistré
                        </h6>
                        <div class="p-3 rounded-3 bg-light border small text-secondary" style="line-height: 1.5;">
                            {{ $rapport->feedback ?? 'Aucun commentaire laissé.' }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL : VALIDATION --}}
    @if ($rapport->statut == 'en_attente')
        <div class="modal fade" id="modalValider" tabindex="-1" aria-labelledby="modalValiderLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <form method="POST" action="{{ route('admin.rapports.valider', $rapport->id) }}">
                        @csrf
                        <div class="modal-header border-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold text-dark" id="modalValiderLabel">Valider le rapport</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <p class="text-muted small">Vous êtes sur le point de valider ce rapport d'activité. Vous
                                pouvez y ajouter des remarques ou des encouragements.</p>
                            <div class="mb-2">
                                <label for="feedbackValider" class="form-label text-dark fw-semibold small">Feedback /
                                    Commentaire (Optionnel)</label>
                                <textarea class="form-control rounded-3" id="feedbackValider" name="feedback" rows="4"
                                    placeholder="Ex: Très bon travail, la structure est claire et concise. 👍"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pb-4 px-4 gap-2">
                            <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-success rounded-3 px-4 fw-bold">Confirmer la
                                validation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MODAL : REJET --}}
        <div class="modal fade" id="modalRejeter" tabindex="-1" aria-labelledby="modalRejeterLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                    <form method="POST" action="{{ route('admin.rapports.rejeter', $rapport->id) }}">
                        @csrf
                        <div class="modal-header border-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold text-danger" id="modalRejeterLabel">Rejeter le rapport</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <p class="text-muted small">Le rejet impose de spécifier un motif clair afin que le stagiaire
                                comprenne les corrections attendues avant sa prochaine soumission.</p>
                            <div class="mb-2">
                                <label for="feedbackRejeter" class="form-label text-dark fw-semibold small">Motif du rejet
                                    (Obligatoire)</label>
                                <textarea class="form-control rounded-3 @error('feedback') is-invalid @enderror" id="feedbackRejeter" name="feedback"
                                    rows="4" required
                                    placeholder="Ex: Les détails techniques de la base de données manquent. Merci de compléter cette section..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pb-4 px-4 gap-2">
                            <button type="button" class="btn btn-light rounded-3 px-3 fw-semibold"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger rounded-3 px-4 fw-bold">Confirmer le
                                rejet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <style>
        .tracking-wider {
            letter-spacing: 0.05em;
        }
    </style>

@endsection

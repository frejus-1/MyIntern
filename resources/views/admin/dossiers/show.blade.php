@extends('admin.layout')

@section('content')
    <div class="container-fluid py-4 animate__animated animate__fadeIn">

        <style>
            .card-hover {
                transition: all 0.2s ease-in-out;
            }

            .card-hover:hover {
                background-color: #e9ecef !important;
                transform: translateY(-2px);
            }

            .icon-box {
                width: 42px;
                height: 42px;
                transition: transform 0.2s ease;
            }

            .card-hover:hover .icon-box {
                transform: scale(1.05);
            }

            .btn-white {
                background-color: #fff;
                color: #495057;
            }

            .btn-white:hover {
                background-color: #f8f9fa;
                color: #212529;
            }

            /* Fix pour la couleur purple absente de Bootstrap natif */
            .text-purple {
                color: #6f42c1 !important;
            }

            .bg-purple-light {
                background-color: rgba(111, 66, 193, 0.1) !important;
            }
        </style>


        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                @php
                    $provenance = $origine ?? request()->query('from', 'tous');

                    switch ($provenance) {
                        case 'attente':
                            $routeRetour = route('admin.dossiers.attente');
                            $titreRetour = 'Retour aux dossiers en attente';
                            break;
                        case 'acceptes':
                            $routeRetour = route('admin.dossiers.acceptes');
                            $titreRetour = 'Retour aux dossiers acceptés';
                            break;
                        case 'refuses':
                            $routeRetour = route('admin.dossiers.refuses');
                            $titreRetour = 'Retour aux dossiers refusés';
                            break;
                        case 'tous':
                        default:
                            $routeRetour = route('admin.dossiers.tous');
                            $titreRetour = 'Retour à la liste globale';
                            break;
                    }

                    // Centralisation des états du dossier pour simplifier le Blade
                    $statut = $user->dossier?->statut;
                    $isAccepte = in_array($statut, ['accepte', 'accepté']);
                    $isRejete = in_array($statut, ['rejete', 'rejeté', 'refuse', 'refusé']);
                    $hasDossier = !is_null($user->dossier);
                @endphp

                <a href="{{ $routeRetour }}"
                    class="btn bg-primary bg-opacity-10 text-primary rounded-4 p-2 d-flex align-items-center justify-content-center shadow-none transition-all"
                    style="width: 45px; height: 45px;" title="{{ $titreRetour }}">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>

                <div>
                    <h4 class="fw-bold mb-0">Dossier de Candidature</h4>
                    <p class="text-muted small mb-0">Gestion et vérification des informations du candidat</p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="me-2">
                    @if ($hasDossier && $isAccepte)
                        <span
                            class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold border border-success border-opacity-25 shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i> Dossier Validé
                        </span>
                    @elseif($hasDossier && $isRejete)
                        <span
                            class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-bold border border-danger border-opacity-25 shadow-sm">
                            <i class="bi bi-x-circle-fill me-1"></i> Dossier Rejeté
                        </span>
                    @elseif($hasDossier)
                        <span
                            class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-bold border border-warning border-opacity-25 shadow-sm">
                            <i class="bi bi-hourglass-split me-1"></i> En attente de revue
                        </span>
                    @else
                        <span
                            class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-bold border border-secondary border-opacity-25 shadow-sm">
                            <i class="bi bi-folder-minus me-1"></i> Aucun dossier créé
                        </span>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button id="btn-valider" onclick="traiterDossier('accepter')"
                        class="btn btn-success rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2"
                        {{ $hasDossier && $isAccepte ? 'disabled data-initial-disabled=true' : 'data-initial-disabled=false' }}>
                        <i class="bi bi-check-circle-fill"></i>
                        <span class="btn-texte">Valider le dossier</span>
                    </button>

                    <button id="btn-rejeter" onclick="traiterDossier('rejeter')"
                        class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm d-flex align-items-center gap-2"
                        {{ $hasDossier && $isRejete ? 'disabled data-initial-disabled=true' : 'data-initial-disabled=false' }}>
                        <i class="bi bi-x-circle-fill"></i>
                        <span class="btn-texte">Rejeter</span>
                    </button>
                </div>
            </div>
        </div>

        @if (session('dossier_success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4"
                role="alert">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div class="fw-medium text-success-emphasis">{{ session('dossier_success') }}</div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('dossier_error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 mb-4"
                role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                <div class="fw-medium text-danger-emphasis">{{ session('dossier_error') }}</div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                    <div class="position-relative d-inline-block mx-auto mb-3">
                        {{-- MODIFICATION : On vérifie si l'utilisateur a un profil stagiaire ET s'il a un avatar --}}
                        @if ($user->stagiaire && $user->stagiaire->avatar)
                            <img src="{{ asset('storage/' . $user->stagiaire->avatar) }}" alt="Avatar"
                                class="rounded-circle img-thumbnail shadow-sm"
                                style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            {{-- Fallback si pas de photo : On affiche l'icône par défaut --}}
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm"
                                style="width: 120px; height: 120px;">
                                <i class="bi bi-person-fill display-4"></i>
                            </div>
                        @endif

                        @if ($hasDossier)
                            <span
                                class="position-absolute bottom-0 end-0 translate-middle badge rounded-pill border border-2 border-white p-2 {{ $isAccepte ? 'bg-success' : ($isRejete ? 'bg-danger' : 'bg-warning') }}">
                                <span class="visually-hidden">Statut</span>
                            </span>
                        @endif
                    </div>

                    <h4 class="fw-bold mb-1 text-dark">{{ $user->name }}</h4>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>

                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                        <span
                            class="badge bg-light text-secondary rounded-pill px-3 py-2 border border-light-subtle fw-medium">
                            <i class="bi bi-calendar3 me-1"></i> Inscrit le
                            {{ $user->created_at ? $user->created_at->format('d/m/Y') : '--/--/----' }}
                        </span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium">
                            ID: #{{ $user->id }}
                        </span>
                    </div>

                    <hr class="text-muted opacity-25 my-3">

                    <div class="text-start d-flex flex-column gap-2">
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3">
                            <i class="bi bi-telephone text-primary fs-5"></i>
                            <div>
                                <span class="d-block text-muted tiny" style="font-size: 0.75rem;">Téléphone</span>
                                <span class="fw-semibold text-dark">{{ $user->number_phone ?? 'Non renseigné' }}</span>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="small text-muted d-block fw-semibold mb-2">École / Université</label>
                            <div class="p-3 bg-light rounded-4 border-0 d-flex align-items-center gap-2">
                                <i class="bi bi-building text-secondary fs-5"></i>
                                <span class="fw-bold text-dark">{{ $user->dossier?->ecole ?? 'Non renseignée' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-4">

                    @if ($hasDossier && $isRejete && $user->dossier->motif_rejet)
                        <div class="col-12 animate__animated animate__headShake">
                            <div
                                class="card border-0 bg-danger bg-opacity-10 text-danger rounded-4 p-4 border-start border-4 border-danger">
                                <h5 class="fw-bold mb-2 d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-octagon-fill"></i> Dossier Rejeté — Motif spécifié
                                </h5>
                                <p
                                    class="mb-0 text-danger-emphasis bg-white bg-opacity-50 p-3 rounded-3 border border-danger border-opacity-25 mt-2 fw-medium">
                                    {{ $user->dossier->motif_rejet }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h5 class="fw-bold mb-4 border-bottom pb-2">
                                <i class="bi bi-card-text me-2 text-primary"></i>Détails du profil
                            </h5>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="text-muted small d-block">Nom complet</label>
                                    <span class="fw-bold text-dark">{{ $user->name }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <label class="text-muted small d-block">Adresse Email</label>
                                    <span class="fw-bold text-dark">{{ $user->email }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <label class="text-muted small d-block">Niveau d'études</label>
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary fw-semibold rounded-3 px-2 py-1">
                                        {{ $user->stagiaire?->niveau ?? 'Non spécifié' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h5 class="fw-bold mb-4 border-bottom pb-2">
                                <i class="bi bi-files me-2 text-primary"></i>Documents du dossier
                            </h5>
                            <div class="d-flex flex-column gap-3">
                                @if ($user->dossier?->cv)
                                    <div role="button"
                                        class="btn-view-pdf d-flex justify-content-between align-items-center p-3 bg-light rounded-4 border-0 shadow-none transition-all card-hover"
                                        data-url="{{ asset('storage/' . $user->dossier->cv) }}"
                                        data-title="Curriculum Vitae (CV) de {{ $user->name }}"
                                        style="cursor: pointer;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div
                                                class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center shadow-sm icon-box">
                                                <i class="bi bi-file-earmark-pdf-fill fs-4"></i>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark small mb-0">Curriculum Vitae
                                                    (CV)</span>
                                                <span class="text-muted tiny" style="font-size: 0.8rem;">Document PDF
                                                    officiel</span>
                                            </div>
                                        </div>
                                        <span
                                            class="btn btn-sm btn-white border border-light-subtle rounded-pill px-3 fw-semibold shadow-sm text-secondary">Visualiser</span>
                                    </div>
                                @endif

                                @if ($user->dossier?->lettre_motivation)
                                    <div role="button"
                                        class="btn-view-pdf d-flex justify-content-between align-items-center p-3 bg-light rounded-4 border-0 shadow-none transition-all card-hover"
                                        data-url="{{ asset('storage/' . $user->dossier->lettre_motivation) }}"
                                        data-title="Lettre de Motivation de {{ $user->name }}"
                                        style="cursor: pointer;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div
                                                class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center shadow-sm icon-box">
                                                <i class="bi bi-envelope-paper-fill fs-4"></i>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark small mb-0">Lettre de
                                                    Motivation</span>
                                                <span class="text-muted tiny" style="font-size: 0.8rem;">Document
                                                    d'introduction</span>
                                            </div>
                                        </div>
                                        <span
                                            class="btn btn-sm btn-white border border-light-subtle rounded-pill px-3 fw-semibold shadow-sm text-secondary">Visualiser</span>
                                    </div>
                                @endif

                                @if ($user->dossier?->piece_identite)
                                    <div role="button"
                                        class="btn-view-pdf d-flex justify-content-between align-items-center p-3 bg-light rounded-4 border-0 shadow-none transition-all card-hover"
                                        data-url="{{ asset('storage/' . $user->dossier->piece_identite) }}"
                                        data-title="Pièce d'identité de {{ $user->name }}" style="cursor: pointer;">
                                        <div class="d-flex align-items-center gap-3">
                                            <div
                                                class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center shadow-sm icon-box">
                                                <i class="bi bi-card-image fs-4"></i>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark small mb-0">Pièce d'identité</span>
                                                <span class="text-muted tiny" style="font-size: 0.8rem;">CNI, Passeport ou
                                                    carte</span>
                                            </div>
                                        </div>
                                        <span
                                            class="btn btn-sm btn-white border border-light-subtle rounded-pill px-3 fw-semibold shadow-sm text-secondary">Visualiser</span>
                                    </div>
                                @endif

                                @if ($user->dossier?->portfolio)
                                    <a href="{{ $user->dossier->portfolio }}" target="_blank"
                                        class="d-flex justify-content-between align-items-center p-3 bg-light rounded-4 border-0 text-decoration-none transition-all card-hover">
                                        <div class="d-flex align-items-center gap-3">
                                            <div
                                                class="bg-purple-light text-purple rounded-3 d-flex align-items-center justify-content-center shadow-sm icon-box">
                                                <i class="bi bi-link-45deg fs-4"></i>
                                            </div>
                                            <div>
                                                <span class="d-block fw-bold text-dark small mb-0">Portfolio en
                                                    ligne</span>
                                                <span class="text-muted tiny" style="font-size: 0.8rem;">Lien externe
                                                    (GitHub, Behance, site pro...)</span>
                                            </div>
                                        </div>
                                        <span
                                            class="btn btn-sm btn-white border border-light-subtle rounded-pill px-3 fw-semibold shadow-sm text-secondary">Ouvrir</span>
                                    </a>
                                @endif

                                @if (
                                    !$hasDossier ||
                                        (!$user->dossier->cv &&
                                            !$user->dossier->lettre_motivation &&
                                            !$user->dossier->piece_identite &&
                                            !$user->dossier->portfolio))
                                    <div class="text-center py-4">
                                        <div class="text-muted mb-2"><i class="bi bi-folder-x fs-1"></i></div>
                                        <p class="text-muted small mb-0">Aucun document n'a été trouvé pour ce candidat.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modals --}}
    <div class="modal fade" id="pdfViewerModal" tabindex="-1" aria-labelledby="pdfViewerModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark ms-2" id="pdfViewerModalLabel">Visualisation du document</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-light border" style="height: 75vh;">
                        <iframe src="" id="pdfFrame" allow="autoplay"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmRejetModal" tabindex="-1" aria-labelledby="confirmRejetModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="confirmRejetModalLabel">Confirmation du rejet</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pt-3 pb-2">
                    <div class="text-center mb-3">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                            style="width: 50px; height: 50px;">
                            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                        </div>
                        <p class="text-muted small mb-0">Le candidat recevra un e-mail lui notifiant le refus ainsi que le
                            motif ci-dessous.</p>
                    </div>

                    <div class="mb-2">
                        <label for="motif_rejet" class="form-label small fw-bold text-secondary">Motif du rejet <span
                                class="text-danger">*</span></label>
                        <textarea id="motif_rejet" rows="4" class="form-control rounded-3 bg-light border-0 shadow-none p-3 small"
                            placeholder="Ex: Le CV fourni n'est pas lisible..." required></textarea>
                        <div id="motif-error" class="text-danger small mt-1 d-none">
                            <i class="bi bi-exclamation-circle me-1"></i> Veuillez spécifier la raison du rejet.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-center gap-2 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary"
                        data-bs-dismiss="modal">Annuler</button>
                    <button type="button" id="btn-confirmer-rejet"
                        class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">Confirmer le rejet</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let rejetModalInstance;

            document.addEventListener('DOMContentLoaded', function() {
                const pdfModal = new bootstrap.Modal(document.getElementById('pdfViewerModal'));
                const modalRejetEl = document.getElementById('confirmRejetModal');

                if (modalRejetEl) {
                    rejetModalInstance = new bootstrap.Modal(modalRejetEl);
                }

                const pdfFrame = document.getElementById('pdfFrame');
                const modalLabel = document.getElementById('pdfViewerModalLabel');

                document.querySelectorAll('.btn-view-pdf').forEach(element => {
                    element.addEventListener('click', function() {
                        const url = this.getAttribute('data-url');
                        const title = this.getAttribute('data-title');

                        if (url) {
                            modalLabel.textContent = title || "Visualisation du document";
                            pdfFrame.setAttribute('src', url);
                            pdfModal.show();
                        }
                    });
                });

                document.getElementById('pdfViewerModal').addEventListener('hidden.bs.modal', function() {
                    pdfFrame.setAttribute('src', '');
                });

                if (modalRejetEl) {
                    modalRejetEl.addEventListener('hidden.bs.modal', function() {
                        document.getElementById('motif_rejet').value = '';
                        document.getElementById('motif-error').className = 'text-danger small mt-1 d-none';
                    });
                }
            });

            function traiterDossier(action) {
                if (action === 'rejeter') {
                    if (rejetModalInstance) {
                        rejetModalInstance.show();
                    }

                    document.getElementById('btn-confirmer-rejet').onclick = function() {
                        const motifInput = document.getElementById('motif_rejet');
                        const errorDiv = document.getElementById('motif-error');
                        const motifText = motifInput.value.trim();

                        if (motifText === '') {
                            errorDiv.classList.remove('d-none');
                            motifInput.classList.add('border', 'border-danger');
                            motifInput.focus();
                            return;
                        }

                        errorDiv.classList.add('d-none');
                        motifInput.classList.remove('border', 'border-danger');

                        if (rejetModalInstance) {
                            rejetModalInstance.hide();
                        }
                        executerRequeteDossier('rejeter', motifText);
                    };
                    return;
                }

                executerRequeteDossier('accepter', null);
            }

            function executerRequeteDossier(action, motif) {
                const btnValider = document.getElementById('btn-valider');
                const btnRejeter = document.getElementById('btn-rejeter');

                const url = action === 'accepter' ?
                    "{{ route('admin.dossiers.accepter', $user->id) }}" :
                    "{{ route('admin.dossiers.rejeter', $user->id) }}";

                if (btnValider) btnValider.disabled = true;
                if (btnRejeter) btnRejeter.disabled = true;

                let payload = {
                    _method: 'PUT'
                };
                if (action === 'rejeter') {
                    payload.motif_rejet = motif;
                }

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            alert("Une erreur est survenue lors du traitement du dossier.");
                            restaurerBoutons(btnValider, btnRejeter);
                        }
                    })
                    .catch(error => {
                        console.error('Erreur technique:', error);
                        alert("Erreur de connexion réseau avec le serveur.");
                        restaurerBoutons(btnValider, btnRejeter);
                    });
            }

            function restaurerBoutons(btnValider, btnRejeter) {
                if (btnValider) {
                    btnValider.disabled = (btnValider.getAttribute('data-initial-disabled') === 'true');
                }
                if (btnRejeter) {
                    btnRejeter.disabled = (btnRejeter.getAttribute('data-initial-disabled') === 'true');
                }
            }
        </script>
    @endpush
@endsection

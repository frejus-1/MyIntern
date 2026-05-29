@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                {{-- Affichage des messages de succès --}}
                @if (session('dossier_success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 border-0 shadow-sm"
                        role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('dossier_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">Récapitulatif de mon dossier</h4>
                        <div class="d-flex align-items-center gap-2">
                            {{-- Bouton Modifier disponible si le dossier n'est pas encore accepté --}}
                            @if (!$dossier->estAccepte())
                                <button type="button"
                                    class="btn btn-sm btn-light border rounded-pill px-3 d-flex align-items-center gap-1"
                                    data-bs-toggle="modal" data-bs-target="#editDossierModal">
                                    <i data-lucide="edit-3" style="width: 16px; height: 16px;"></i> Corriger
                                </button>
                            @endif
                            <span
                                class="badge @if ($dossier->estAccepte()) bg-success @elseif($dossier->estRejete()) bg-danger @else bg-warning @endif rounded-pill px-3 py-2">
                                {{ ucfirst(str_replace('_', ' ', $dossier->statut)) }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-4 p-3 bg-light rounded-4">
                            <label class="text-muted small fw-bold mb-1">École / Établissement</label>
                            <p class="mb-0 fw-semibold">{{ $dossier->ecole }}</p>
                        </div>

                        <h6 class="fw-bold mb-3">Documents transmis</h6>

                        <div class="list-group gap-3">
                            {{-- CV --}}
                            @if ($dossier->cv)
                                <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                        <i data-lucide="file-text" class="text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold">Curriculum Vitae</p>
                                    </div>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-preview-pdf"
                                        data-bs-toggle="modal" data-bs-target="#pdfPreviewModal"
                                        data-url="{{ asset('storage/' . $dossier->cv) }}"
                                        data-title="Mon Curriculum Vitae (CV)">
                                        Visionner
                                    </button>
                                </div>
                            @endif

                            {{-- Lettre de motivation --}}
                            @if ($dossier->lettre_motivation)
                                <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                    <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                        <i data-lucide="mail" class="text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold">Lettre de Motivation</p>
                                    </div>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-preview-pdf"
                                        data-bs-toggle="modal" data-bs-target="#pdfPreviewModal"
                                        data-url="{{ asset('storage/' . $dossier->lettre_motivation) }}"
                                        data-title="Ma Lettre de Motivation">
                                        Visionner
                                    </button>
                                </div>
                            @endif

                            {{-- Portfolio --}}
                            @if ($dossier->portfolio)
                                <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                    <div class="bg-purple bg-opacity-10 p-2 rounded-3 me-3"
                                        style="background-color: rgba(111, 66, 193, 0.1);">
                                        <i data-lucide="link" style="color: #6f42c1;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold">Portfolio / Réalisations</p>
                                    </div>
                                    @if (filter_var($dossier->portfolio, FILTER_VALIDATE_URL))
                                        <a href="{{ $dossier->portfolio }}" target="_blank"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            Visiter <i class="bi bi-box-arrow-up-right small ms-1"></i>
                                        </a>
                                    @else
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-preview-pdf"
                                            data-bs-toggle="modal" data-bs-target="#pdfPreviewModal"
                                            data-url="{{ asset('storage/' . $dossier->portfolio) }}"
                                            data-title="Mon Portfolio">
                                            Visionner
                                        </button>
                                    @endif
                                </div>
                            @endif

                            {{-- Pièce d'identité --}}
                            @if ($dossier->piece_identite)
                                <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                    <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3">
                                        <i data-lucide="credit-card" class="text-info"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold">Pièce d'Identité</p>
                                    </div>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3 btn-preview-pdf"
                                        data-bs-toggle="modal" data-bs-target="#pdfPreviewModal"
                                        data-url="{{ asset('storage/' . $dossier->piece_identite) }}"
                                        data-title="Ma Pièce d'Identité">
                                        Visionner
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if ($dossier->estRejete())
                            <div class="mt-4 p-3 border-start border-danger border-4 bg-danger bg-opacity-10 rounded-3">
                                <h6 class="text-danger fw-bold"><i class="bi bi-info-circle me-2"></i>Motif du rejet</h6>
                                <p class="small mb-0">{{ $dossier->motif_rejet }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-light border-0 p-4 text-center">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i> Retour au tableau de bord
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔄 FENÊTRE MODALE DE MODIFICATION DU DOSSIER -->
    @if (!$dossier->estAccepte())
        <div class="modal fade" id="editDossierModal" tabindex="-1" aria-labelledby="editDossierModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <form action="{{ route('dossier.update', $dossier->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="modal-header bg-white border-0 py-3 px-4 border-bottom">
                            <h5 class="modal-title fw-bold text-dark" id="editDossierModalLabel">Mettre à jour mon dossier
                            </h5>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4 bg-light">
                            {{-- Erreurs de validation spécifiques --}}
                            @if ($errors->any())
                                <div class="alert alert-danger rounded-3 border-0 small mb-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">École / Établissement</label>
                                <input type="text" name="ecole"
                                    class="form-control rounded-3 border-0 shadow-sm px-3 py-2"
                                    value="{{ old('ecole', $dossier->ecole) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Curriculum Vitae (PDF)</label>
                                <input type="file" name="cv"
                                    class="form-control rounded-3 border-0 shadow-sm px-3 py-2" accept="application/pdf">
                                <div class="form-text text-muted small">Laissez vide pour conserver le fichier actuel.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Lettre de Motivation (PDF)</label>
                                <input type="file" name="lettre_motivation"
                                    class="form-control rounded-3 border-0 shadow-sm px-3 py-2" accept="application/pdf">
                                <div class="form-text text-muted small">Laissez vide pour conserver le fichier actuel.
                                </div>
                            </div>

                            {{-- Input Portfolio (Corrigé en type="text" pour gérer le lien URL) --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Portfolio (Lien URL)</label>
                                <input type="url" name="portfolio"
                                    class="form-control rounded-3 border-0 shadow-sm px-3 py-2"
                                    placeholder="https://github.com/... ou https://behance.net/..."
                                    value="{{ old('portfolio', $dossier->portfolio) }}">
                                <div class="form-text text-muted small">Ajoutez le lien vers votre portfolio ou laissez
                                    vide pour conserver l'actuel.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">Pièce d'Identité (PDF, Image)</label>
                                <input type="file" name="piece_identite"
                                    class="form-control rounded-3 border-0 shadow-sm px-3 py-2"
                                    accept="application/pdf,image/*">
                                <div class="form-text text-muted small">Laissez vide pour conserver le fichier actuel.
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer bg-white border-0 py-3 px-4 border-top">
                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3"
                                data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 shadow-sm">Enregistrer
                                les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- FENÊTRE MODALE UNIQUE POUR L'APERÇU DES PDF -->
    <div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div
                    class="modal-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="modal-title fw-bold text-dark" id="pdfPreviewModalLabel">Visualisation du document</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-light" style="height: 75vh;">
                    <iframe id="pdfViewerFrame" src="" width="100%" height="100%"
                        style="border: none;"></iframe>
                </div>
                <div class="modal-footer bg-white border-0 py-2 px-4 d-flex justify-content-between border-top">
                    <span class="text-muted small"><i class="bi bi-shield-check me-1"></i> Aperçu sécurisé
                        monStagiaire</span>
                    <a id="pdfExternalLink" href="#" target="_blank"
                        class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Ouvrir grand écran
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pdfViewerFrame = document.getElementById('pdfViewerFrame');
            const pdfPreviewModalLabel = document.getElementById('pdfPreviewModalLabel');
            const pdfExternalLink = document.getElementById('pdfExternalLink');
            const pdfPreviewModal = document.getElementById('pdfPreviewModal');

            // Intercepte le clic sur les boutons de visionnage
            document.querySelectorAll('.btn-preview-pdf').forEach(button => {
                button.addEventListener('click', function() {
                    const url = this.getAttribute('data-url');
                    const title = this.getAttribute('data-title');

                    // Injecte dynamiquement les données dans la modale avant qu'elle ne s'affiche
                    pdfPreviewModalLabel.textContent = title;
                    pdfViewerFrame.setAttribute('src', url);
                    pdfExternalLink.setAttribute('href', url);
                });
            });

            // Nettoie l'iframe à la fermeture de la modale pour stopper le traitement du fichier en arrière-plan
            if (pdfPreviewModal) {
                pdfPreviewModal.addEventListener('hidden.bs.modal', function() {
                    pdfViewerFrame.setAttribute('src', '');
                });
            }

            // Initialisation des icônes vectorielles Lucide
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush

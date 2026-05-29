@extends('admin.layout')

@section('content')
    <div class="container-fluid py-4 animate__animated animate__fadeIn">

        <!-- Messages de notification Flash -->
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

        <!-- En-tête de page -->
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1 text-danger">
                <i class="bi bi-x-circle-fill me-2"></i>Dossiers Refusés
            </h3>
            <p class="text-muted mb-0">
                <i class="bi bi-clock-history me-1"></i>Historique des candidatures rejetées.
            </p>
        </div>

        <!-- Tableau des dossiers -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden border-top border-danger border-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-muted">
                    <thead>
                        <tr class="table-light">
                            <th class="ps-4 py-3"><i class="bi bi-person-badge me-1"></i>Stagiaire</th>
                            <th class="py-3"><i class="bi bi-envelope me-1"></i>Email</th>
                            <th class="py-3"><i class="bi bi-calendar-x me-1"></i>Date de refus</th>
                            <th class="text-end pe-4 py-3"><i class="bi bi-tools me-1"></i>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stagiaires as $user)
                            <tr>
                                <td class="ps-4 text-dark fw-semibold">
                                    <i class="bi bi-person text-danger me-2"></i>{{ $user->name }}
                                </td>
                                <td>
                                    <span class="text-secondary">{{ $user->email }}</span>
                                </td>
                                <td class="small">
                                    <i
                                        class="bi bi-clock me-1 opacity-50"></i>{{ $user->updated_at->format('d/m/Y à H:i') }}
                                </td>
                                <td class="text-end pe-4">
                                    <!-- Formulaire lié au bouton de confirmation -->
                                    <!-- Formulaire mis à jour avec la bonne route et méthode POST brute -->
                                    <form id="form-reexaminer-{{ $user->id }}"
                                        action="{{ route('admin.dossiers.reexaminer', $user->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <input type="hidden" name="flash_scope" value="dossier">

                                        <button type="button"
                                            onclick="confirmerReexamen({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                            class="btn btn-outline-success btn-sm rounded-pill px-3 fw-medium shadow-sm transition-all">
                                            <i class="bi bi-arrow-clockwise me-1"></i>Réexaminer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted bg-light bg-opacity-25">
                                    <div class="mb-2"><i class="bi bi-folder-x display-6 text-muted opacity-50"></i></div>
                                    <p class="mb-0 small fw-medium">La liste des dossiers refusés est vide.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($stagiaires->hasPages())
                <div class="card-footer bg-white border-0 p-3">
                    {{ $stagiaires->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL : CONFIRMATION DU RÉEXAMEN DU DOSSIER-->
    <!-- ========================================== -->
    <div class="modal fade" id="confirmReexamenModal" tabindex="-1" aria-labelledby="confirmReexamenModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="confirmReexamenModalLabel">Réexamen de dossier</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width: 60px; height: 60px;">
                        <i class="bi bi-arrow-clockwise fs-3 animate__animated animate__spin"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Réexaminer la candidature ?</h5>
                    <p class="text-muted small mb-0">Vous allez replacer le dossier de <strong id="modal-candidate-name"
                            class="text-dark"></strong> en statut <span
                            class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded">En attente</span> afin de
                        pouvoir l'évaluer à nouveau.</p>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex justify-content-center gap-2 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary"
                        data-bs-dismiss="modal">Annuler</button>
                    <button type="button" id="btn-confirmer-submit"
                        class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">Confirmer</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let reexamenModalInstance;
            let currentTargetFormId = null;

            document.addEventListener('DOMContentLoaded', function() {
                reexamenModalInstance = new bootstrap.Modal(document.getElementById('confirmReexamenModal'));

                // Exécution de la soumission lorsque l'utilisateur valide le modal
                document.getElementById('btn-confirmer-submit').addEventListener('click', function() {
                    if (currentTargetFormId) {
                        const targetForm = document.getElementById(currentTargetFormId);
                        if (targetForm) {
                            // Verrouille le bouton du modal pour éviter les doubles clics
                            this.disabled = true;
                            this.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Traitement...';
                            targetForm.submit();
                        }
                    }
                });
            });

            /**
             * Déclenche le modal de confirmation personnalisé
             */
            function confirmerReexamen(userId, userName) {
                currentTargetFormId = `form-reexaminer-${userId}`;
                document.getElementById('modal-candidate-name').textContent = userName;
                reexamenModalInstance.show();
            }
        </script>
    @endpush
@endsection

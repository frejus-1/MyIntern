@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">Récapitulatif de mon dossier</h4>
                        <span
                            class="badge @if ($dossier->estAccepte()) bg-success @elseif($dossier->estRejete()) bg-danger @else bg-warning @endif rounded-pill px-3 py-2">
                            {{ ucfirst(str_replace('_', ' ', $dossier->statut)) }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-4 p-3 bg-light rounded-4">
                            <label class="text-muted small fw-bold mb-1">École / Établissement</label>
                            <p class="mb-0 fw-semibold">{{ $dossier->ecole }}</p>
                        </div>

                        <h6 class="fw-bold mb-3">Documents transmis</h6>

                        <div class="list-group gap-3">
                            {{-- CV --}}
                            <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                    <i data-lucide="file-text" class="text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fw-bold">Curriculum Vitae</p>
                                </div>
                                <a href="{{ asset('storage/' . $dossier->cv) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">Visionner</a>
                            </div>

                            {{-- Lettre de motivation --}}
                            <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                    <i data-lucide="mail" class="text-success"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fw-bold">Lettre de Motivation</p>
                                </div>
                                <a href="{{ asset('storage/' . $dossier->lettre_motivation) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">Visionner</a>
                            </div>

                            {{-- Pièce d'identité --}}
                            <div class="list-group-item border rounded-4 d-flex align-items-center p-3">
                                <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3">
                                    <i data-lucide="credit-card" class="text-info"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-0 fw-bold">Pièce d'Identité</p>
                                </div>
                                <a href="{{ asset('storage/' . $dossier->piece_identite) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">Visionner</a>
                            </div>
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
@endsection

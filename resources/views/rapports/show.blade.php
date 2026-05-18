@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- HEADER --}}
    <div class="d-flex align-items-center justify-content-between mb-4">

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('archive') }}"
               class="btn btn-light border rounded-circle d-flex align-items-center justify-content-center"
               style="width:40px; height:40px;">
                <i data-lucide="arrow-left"></i>
            </a>

            <div>
                <h3 class="fw-bold mb-0">Détail du rapport</h3>
                <p class="text-muted mb-0">
                    {{ \Carbon\Carbon::parse($rapport->date)->format('d/m/Y') }}
                </p>
            </div>
        </div>

        {{-- STATUT --}}
        @php
            $statusClasses = [
                'validé' => 'bg-success text-white',
                'rejeté' => 'bg-danger text-white',
                'en_attente' => 'bg-warning text-dark',
            ];
            $badgeClass = $statusClasses[$rapport->statut] ?? 'bg-secondary text-white';
        @endphp

        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
            {{ $rapport->statut }}
        </span>

    </div>

    {{-- CONTENU --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h6 class="fw-bold mb-3 text-muted">Contenu du rapport</h6>

            @if($rapport->contenu)
                <div class="p-3 bg-light rounded-4" style="white-space: pre-line;">
                    {{ $rapport->contenu }}
                </div>
            @else
                <p class="text-muted mb-0">Aucun contenu texte.</p>
            @endif

        </div>
    </div>

    {{-- FICHIER --}}
    @if($rapport->fichier)
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <h6 class="fw-bold mb-3 text-muted">Fichier joint</h6>

                <a href="{{ asset('storage/' . $rapport->fichier) }}"
                   target="_blank"
                   class="btn btn-primary rounded-pill d-inline-flex align-items-center gap-2 shadow-sm">

                    <i data-lucide="file-text"></i>
                    Ouvrir / Télécharger PDF
                </a>

            </div>
        </div>
    @endif

</div>
@endsection
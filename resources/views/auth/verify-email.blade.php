@extends('layouts.guest')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg border-0 rounded-4 p-4 animate__animated animate__fadeIn"
            style="max-width: 450px; width:100%;">

            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-3">
                    <i class="bi bi-shield-lock-fill text-primary fs-2"></i>
                </div>
                <h4 class="fw-bold text-dark">Vérification de l'email</h4>
                <p class="text-muted small">
                    Un code a été envoyé à : <br>
                    <strong>
                        @if (auth()->check())
                            {{ auth()->user()->email }}
                        @elseif(session('login_attempt_id'))
                            {{ \App\Models\User::find(session('login_attempt_id'))->email ?? 'votre email' }}
                        @else
                            votre adresse email
                        @endif
                    </strong>
                </p>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 small py-2 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.verify.code') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark small text-uppercase d-block text-center mb-3">Code de
                        confirmation</label>
                    <input type="text" name="code" maxlength="6"
                        class="form-control form-control-lg text-center fw-bold border-primary border-opacity-25 shadow-sm rounded-4"
                        placeholder="······" style="letter-spacing: 12px; font-size: 1.5rem;" required>

                    @error('code')
                        <div class="text-danger small mt-2 text-center">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-3 py-3 fw-bold shadow-sm">
                    Confirmer mon inscription
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <p class="text-muted small mb-2">Vous n'avez pas reçu le code ?</p>
                    <button type="submit" class="btn btn-outline-secondary btn-sm px-4 rounded-pill fw-bold">
                        Renvoyer le code
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

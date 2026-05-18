@extends('admin.layout')

@section('content')
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="fw-bold" style="letter-spacing: -1px;">Tableau de Bord</h2>
            <p class="text-muted">Analyse des performances et suivi en temps réel.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card shadow-sm p-4 h-100 bg-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary">
                        <i data-lucide="users" size="24"></i>
                    </div>
                    <div class="text-success fw-bold small">+12%</div>
                </div>
                <h6 class="text-muted fw-bold small text-uppercase">Stagiaires</h6>
                <h2 id="totalStagiaires" class="fw-bold mb-0">{{ $totalStagiaires }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card shadow-sm p-4 h-100 bg-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="p-3 rounded-4 bg-warning bg-opacity-10 text-warning">
                        <i data-lucide="clock-3" size="24"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">Urgent</span>
                </div>
                <h6 class="text-muted fw-bold small text-uppercase">Rapports en attente</h6>
                <h2 id="rapportsEnAttente" class="fw-bold mb-0">{{ $rapportsEnAttente }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stat-card shadow-sm p-4 h-100 bg-white">
                <div class="d-flex justify-content-between mb-4">
                    <div class="p-3 rounded-4 bg-danger bg-opacity-10 text-danger">
                        <i data-lucide="check-circle-2" size="24"></i>
                    </div>
                </div>
                <h6 class="text-muted fw-bold small text-uppercase">Présences du jour</h6>
                <h2 id="presencesAujourdhui" class="fw-bold mb-0">{{ $presencesAujourdhui }}</h2>
            </div>
        </div>

    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="p-5 shadow-lg position-relative overflow-hidden"
                style="border-radius: 35px; background: linear-gradient(135deg, #1e1b4b, #312e81);">
                <div class="position-absolute translate-middle"
                    style="right: -50px; top: 50%; width: 200px; height: 200px; background: rgba(99, 102, 241, 0.2); border-radius: 50%; filter: blur(50px);">
                </div>

                <div class="row align-items-center position-relative">
                    <div class="col-md-8 text-white">
                        <h3 class="fw-bold mb-3">Besoin de valider les accès ?</h3>
                        <p class="opacity-75 mb-0">De nouveaux stagiaires attendent votre approbation pour commencer leur
                            parcours.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-4 mt-md-0">
                        <a href="{{ route('admin.inscriptions') }}"
                            class="btn btn-light btn-lg rounded-pill px-5 fw-bold shadow">
                            Gérer les accès
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateDashboard() {
            fetch("{{ route('admin.dashboard.data') }}")
                .then(response => response.json())
                .then(data => {

                    // Animation simple (effet smooth)
                    animateValue("totalStagiaires", data.totalStagiaires);
                    animateValue("rapportsEnAttente", data.rapportsEnAttente);
                    animateValue("presencesAujourdhui", data.presencesAujourdhui);

                })
                .catch(err => console.error("Erreur AJAX :", err));
        }

        // Animation compteur 🔥
        function animateValue(id, newValue) {
            let el = document.getElementById(id);
            let oldValue = parseInt(el.innerText) || 0;

            let duration = 500;
            let start = null;

            function step(timestamp) {
                if (!start) start = timestamp;
                let progress = timestamp - start;
                let value = Math.floor(oldValue + (newValue - oldValue) * (progress / duration));
                el.innerText = value;

                if (progress < duration) {
                    requestAnimationFrame(step);
                } else {
                    el.innerText = newValue;
                }
            }

            requestAnimationFrame(step);
        }

        // 🔁 Refresh toutes les 5 secondes
        setInterval(updateDashboard, 5000);
    </script>
@endsection

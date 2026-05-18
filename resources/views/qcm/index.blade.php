<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Évaluation QCM</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">

    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .exam-card {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .title {
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -0.025em;
            margin-bottom: 30px;
        }

        /* TIMER & SCORE AREA */
        .info-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .timer-pill {
            background: #f1f5f9;
            padding: 8px 16px;
            border-radius: 99px;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timer-pill.danger {
            background: #fef2f2;
            color: #ef4444;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            50% {
                opacity: 0.7;
            }
        }

        /* PROGRESS BAR */
        .progress-container {
            margin-bottom: 35px;
        }

        .progress {
            height: 10px;
            border-radius: 10px;
            background-color: #f1f5f9;
        }

        .progress-bar {
            background: var(--primary);
            border-radius: 10px;
            transition: width 0.4s ease;
        }

        /* QUESTION BOX */
        .question-box {
            display: none;
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .question-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.4;
            margin-bottom: 25px;
        }

        /* OPTIONS STYLING */
        .option {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border: 2px solid #f1f5f9;
            border-radius: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .option:hover {
            border-color: #e2e8f0;
            background-color: #f8fafc;
        }

        /* Quand le radio est coché, on style le parent */
        input[type="radio"]:checked+.option-text {
            color: var(--primary);
            font-weight: 600;
        }

        .option:has(input[type="radio"]:checked) {
            border-color: var(--primary);
            background-color: #eef2ff;
        }

        input[type="radio"] {
            width: 1.2rem;
            height: 1.2rem;
            margin-right: 15px;
            accent-color: var(--primary);
        }

        /* BUTTONS */
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 35px;
        }

        .btn-nav {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-prev {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .btn-prev:hover {
            background: #f1f5f9;
        }

        .btn-next {
            background: var(--primary);
            color: white;
            border: none;
            flex-grow: 1;
        }

        .btn-next:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-submit {
            background: #10b981;
            color: white;
            border: none;
            display: none;
            flex-grow: 1;
        }

        .btn-submit:hover {
            background: #059669;
        }
    </style>
</head>

<body>

    <div class="exam-card">
        <h2 class="title text-center">
            <i class="bi bi-journal-check text-primary me-2"></i>Évaluation Finale
        </h2>
        <div class="info-bar">
            <div id="timerBox" class="timer-pill">
                ⏱ <span id="timer">--</span>
            </div>
            <div class="timer-pill">
                ✅ <span id="liveScore">0</span> / {{ count($questions) }}
            </div>
        </div>

        <div class="progress-container">
            <div class="progress">
                <div id="progressBar" class="progress-bar" role="progressbar" style="width: 0%"></div>
            </div>
        </div>

        <form method="POST" action="/qcm" id="form">
            @csrf

            @foreach ($questions as $i => $q)
                <div class="question-box" id="q{{ $i }}">
                    <div class="question-title">
                        <span class="text-muted" style="font-size: 0.9rem; display: block; margin-bottom: 5px;">Question
                            {{ $i + 1 }} sur {{ count($questions) }}</span>
                        {{ $q->question }}
                    </div>

                    <div class="options-list">
                        @foreach ($q->answers as $a)
                            <label class="option">
                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
                                <span class="option-text">{{ $a->answer }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="actions">
                <button type="button" class="btn btn-prev btn-nav" id="btnPrev" onclick="prev()">Précédent</button>
                <button type="button" class="btn btn-next btn-nav" id="btnNext" onclick="next()">Suivant</button>
                <button type="submit" class="btn btn-submit btn-nav" id="btnSubmit">Terminer l'examen</button>
            </div>
        </form>
    </div>

    <script>
        let time = 300;
        let current = 0;
        let total = {{ count($questions) }};
        let violations = 0;
        let isSubmitting = false; // <-- NOUVEAU : Verrou pour la redirection
        const form = document.getElementById('form');

        /* ================= TIMER ================= */
        const timerInterval = setInterval(() => {
            let min = Math.floor(time / 60);
            let sec = time % 60;
            const timerElement = document.getElementById('timer');
            timerElement.innerText = `${min}:${sec < 10 ? '0' : ''}${sec}`;

            if (time <= 60) {
                document.getElementById('timerBox').classList.add('danger');
            }

            if (time <= 0) {
                clearInterval(timerInterval);
                isSubmitting = true; // On verrouille avant le submit auto
                form.submit();
            }
            time--;
        }, 1000);

        /* ================= NAVIGATION ================= */
        function show(i) {
            document.querySelectorAll('.question-box').forEach(q => q.style.display = 'none');
            document.getElementById('q' + i).style.display = 'block';

            let percent = ((i + 1) / total) * 100;
            document.getElementById('progressBar').style.width = percent + '%';

            document.getElementById('btnPrev').style.visibility = (i === 0) ? 'hidden' : 'visible';

            if (i === total - 1) {
                document.getElementById('btnNext').style.display = 'none';
                document.getElementById('btnSubmit').style.display = 'block';
            } else {
                document.getElementById('btnNext').style.display = 'block';
                document.getElementById('btnSubmit').style.display = 'none';
            }
        }

        function next() {
            let qBox = document.getElementById('q' + current);
            if (!qBox.querySelector('input:checked')) {
                alert("Veuillez sélectionner une réponse avant de continuer.");
                return;
            }
            if (current < total - 1) {
                current++;
                show(current);
            }
        }

        function prev() {
            if (current > 0) {
                current--;
                show(current);
            }
        }

        show(0);

        /* ================= SCORE LIVE ================= */
        document.querySelectorAll('.options-list input[type="radio"]').forEach(input => {
            input.addEventListener('change', () => {
                const score = document.querySelectorAll('.options-list input[type="radio"]:checked').length;
                document.getElementById('liveScore').innerText = score;
            });
        });

        /* ================= ANTI-TRICHE AVEC VERROU ================= */

        function punish(reason) {
            if (isSubmitting) return; // <-- SI ON ENVOIE LE FORMULAIRE, ON NE PUNIT PAS

            violations++;
            let limit = 2;

            if (violations < limit) {
                alert(`Attention ! Le changement d'onglet est interdit. (Avertissement ${violations}/${limit})`);
            } else {
                isSubmitting = true; // On verrouille pour éviter les doubles alertes
                alert("Tricherie répétée : l'examen est soumis automatiquement.");
                form.submit();
            }
        }

        // Gestion de la soumission manuelle
        form.addEventListener('submit', () => {
            isSubmitting = true; // <-- ON DÉSACTIVE L'ANTI-TRICHE ICI
        });

        // 1. Détection de changement d'onglet
        document.addEventListener("visibilitychange", () => {
            if (document.hidden && !isSubmitting) { // <-- VERIFICATION DU VERROU
                punish("Changement d'onglet ou fenêtre quittée");
            }
        });

        // 2. Gestion du Plein Écran
        function startFullScreen() {
            if (!document.fullscreenElement && !isSubmitting) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.log("Plein écran refusé");
                });
            }
        }

        document.addEventListener('click', startFullScreen, {
            once: true
        });

        document.addEventListener("fullscreenchange", () => {
            if (!document.fullscreenElement && !isSubmitting) { // <-- VERIFICATION DU VERROU
                punish("Sortie du mode plein écran");
            }
        });

        // 3. Blocage clic droit et raccourcis
        document.addEventListener('contextmenu', e => {
            if (!isSubmitting) e.preventDefault();
        });

        document.addEventListener('keydown', e => {
            if (isSubmitting) return;

            if (e.keyCode == 123 ||
                (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) ||
                (e.ctrlKey && (e.keyCode == 85 || e.keyCode == 67 || e.keyCode == 86))) {
                e.preventDefault();
                punish("Raccourci interdit");
            }
        });

        /* ================= AUTOSAVE ================= */
        setInterval(() => {
            if (isSubmitting) return;
            const formData = new FormData(form);
            fetch('/autosave-qcm', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            }).catch(err => console.log("Erreur sauvegarde auto"));
        }, 10000);
    </script>

</body>

</html>

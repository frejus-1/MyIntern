<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat QCM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
    <style>
        :root {
            --success: #10b981;
            --danger: #ef4444;
            --primary: #6366f1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .result-card {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            text-align: center;
            animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Graphique de score circulaire */
        .score-circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: radial-gradient(closest-side, white 79%, transparent 80% 100%),
                conic-gradient({{ $score >= 80 ? 'var(--success)' : 'var(--danger)' }} {{ $score }}%, #f1f5f9 0);
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .score-value {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 99px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }

        .status-valid {
            background: #ecfdf5;
            color: var(--success);
        }

        .status-fail {
            background: #fef2f2;
            color: var(--danger);
        }

        h2 {
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .stats-box {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 25px 0;
            padding: 15px;
            background: #f8fafc;
            border-radius: 16px;
        }

        .stat-item span {
            display: block;
        }

        .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
        }

        .stat-value {
            font-size: 1.1rem;
            color: #1e293b;
            font-weight: 700;
        }

        .btn-action {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn-primary-custom:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            color: white;
        }

        .btn-outline {
            border: 2px solid #e2e8f0;
            color: #64748b;
            margin-top: 10px;
        }

        .btn-outline:hover {
            background: #f1f5f9;
        }
    </style>
</head>

<body>

    <div class="result-card">

        @if ($score >= 80)
            <div class="status-badge status-valid">Validation Réussie</div>
            <h2>Félicitations !</h2>
            <p class="text-muted">Votre profil est désormais <b>actif</b>.</p>
        @else
            <div class="status-badge status-fail">Score Insuffisant</div>
            <h2>Presque...</h2>
            <p class="text-muted">Vous devez obtenir 80% pour valider.</p>
        @endif

        <div class="score-circle">
            <div class="score-value">{{ $score }}%</div>
        </div>

        <div class="stats-box">
            <div class="stat-item">
                <span class="stat-label">Correct</span>
                <span class="stat-value text-success">{{ $correct }}</span>
            </div>
            <div class="stat-item" style="border-left: 1px solid #e2e8f0; padding-left: 20px;">
                <span class="stat-label">Total</span>
                <span class="stat-value">{{ $total }}</span>
            </div>
        </div>

        <div class="mt-4">
            @if ($score >= 80)
                <a href="/dashboard" class="btn-action btn-primary-custom shadow-sm">
                    Accéder à mon Dashboard
                </a>
            @else
                <a href="/qcm" class="btn-action btn-primary-custom shadow-sm">
                    Réessayer le test
                </a>
                <a href="/dashboard" class="btn-action btn-outline">
                    Retour  à mon Dashboard
                </a>
            @endif
        </div>

    </div>

</body>

</html>

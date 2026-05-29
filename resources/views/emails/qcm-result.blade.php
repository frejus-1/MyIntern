<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat de votre évaluation</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
</head>

<body
    style="margin: 0; padding: 0; background-color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
        <tr>
            <td align="center" style="padding: 40px 0;">

                <!-- Conteneur Principal -->
                <table border="0" cellpadding="0" cellspacing="0" width="600"
                    style="background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">

                    <!-- Header avec dégradé -->
                    <tr>
                        <td align="center"
                            style="background: linear-gradient(135deg, #6366f1, #a855f7); padding: 40px 20px;">
                            <h1
                                style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -1px;">
                                MyIntern
                            </h1>
                        </td>
                    </tr>

                    <!-- Contenu -->
                    <tr>
                        <td style="padding: 40px;">
                            <h2 style="color: #1e293b; margin-top: 0; font-size: 22px;">
                                Bonjour {{ $user->name }} 👋
                            </h2>
                            <p style="color: #64748b; line-height: 1.6; font-size: 16px;">
                                Votre test QCM a été traité par notre système. Voici le récapitulatif de vos
                                performances :
                            </p>

                            <!-- Carte de Score -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #f1f5f9; border-radius: 15px; margin: 30px 0;">
                                <tr>
                                    <td style="padding: 25px; text-align: center;">
                                        <div
                                            style="font-size: 14px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">
                                            Score Final</div>
                                        <div style="font-size: 48px; color: #4f46e5; font-weight: 800; margin: 10px 0;">
                                            {{ number_format($score, 0) }}%
                                        </div>
                                        <div style="font-size: 15px; color: #475569;">
                                            <strong>{{ $correct }}</strong> bonnes réponses sur
                                            <strong>{{ $total }}</strong>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Badge de Statut -->
                            @if ($score >= 80)
                                <div
                                    style="background-color: #dcfce7; border-left: 4px solid #22c55e; padding: 20px; border-radius: 8px;">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td style="color: #166534; font-size: 15px;">
                                                <strong>✅ Félicitations !</strong><br>
                                                Votre score est excellent. Votre compte a été activé automatiquement et
                                                vous pouvez désormais accéder à votre dashboard.
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div style="text-align: center; margin-top: 30px;">
                                    <a href="{{ url('/dashboard') }}"
                                        style="background-color: #4f46e5; color: #ffffff; padding: 15px 35px; border-radius: 12px; text-decoration: none; font-weight: 700; display: inline-block;">Accéder
                                        à mon espace</a>
                                </div>
                            @else
                                <div
                                    style="background-color: #fee2e2; border-left: 4px solid #ef4444; padding: 20px; border-radius: 8px;">
                                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td style="color: #991b1b; font-size: 15px;">
                                                <strong>⚠️ Information</strong><br>
                                                Votre score est inférieur au seuil d'activation automatique (80%). Votre
                                                dossier va être examiné manuellement par un administrateur.Ou repasser demain pour passer le test(24H).
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            @endif

                            <p
                                style="color: #94a3b8; font-size: 14px; margin-top: 40px; text-align: center; border-top: 1px solid #f1f5f9; pt: 20px;">
                                Si vous avez des questions, répondez simplement à cet email.<br>
                                <strong>L'équipe de gestion des stages</strong>
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table border="0" cellpadding="0" cellspacing="0" width="600">
                    <tr>
                        <td style="padding: 20px; text-align: center; color: #94a3b8; font-size: 12px;">
                            &copy; {{ date('Y') }} MyIntern. Cotonou, Bénin.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>

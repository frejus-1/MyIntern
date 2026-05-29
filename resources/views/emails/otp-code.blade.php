<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de sécurité</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_source.png') }}?v={{ time() }}">
</head>

<body
    style="margin: 0; padding: 0; background-color: #f8fafc; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
        <tr>
            <td align="center" style="padding: 40px 10px;">

                <!-- Container principal -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0"
                    style="max-width: 480px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">

                    <!-- Header / Logo -->
                    <tr>
                        <td align="center" style="padding: 40px 40px 20px 40px;">
                            <div
                                style="width: 48px; height: 48px; background-color: #eff6ff; border-radius: 12px; display: inline-block; line-height: 48px;">
                                <span style="font-size: 24px;">🔐</span>
                            </div>
                            <h2
                                style="margin: 20px 0 10px 0; color: #1e293b; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">
                                Réinitialisation</h2>
                            <p style="margin: 0; color: #64748b; font-size: 15px; line-height: 1.5;">
                                Pour sécuriser votre compte, veuillez saisir le code de vérification ci-dessous.
                            </p>
                        </td>
                    </tr>

                    <!-- Zone du Code -->
                    <tr>
                        <td align="center" style="padding: 0 40px;">
                            <div
                                style="margin: 20px 0; padding: 24px; background-color: #f1f5f9; border-radius: 12px; border: 1px dashed #cbd5e1;">
                                <span
                                    style="font-family: 'Courier New', Courier, monospace; font-size: 36px; font-weight: 800; letter-spacing: 8px; color: #4f46e5; display: block;">
                                    {{ $code }}
                                </span>
                            </div>
                        </td>
                    </tr>

                    <!-- Info d'expiration -->
                    <tr>
                        <td align="center" style="padding: 0 40px 40px 40px;">
                            <p style="margin: 0; font-size: 13px; color: #94a3b8;">
                                Ce code expire dans <strong style="color: #64748b;">10 minutes</strong>.
                            </p>

                            <table role="presentation" border="0" cellspacing="0" cellpadding="0"
                                style="margin-top: 30px; width: 100%;">
                                <tr>
                                    <td style="height: 1px; background-color: #f1f5f9;"></td>
                                </tr>
                            </table>

                            <p style="margin: 20px 0 0 0; font-size: 12px; line-height: 1.4; color: #cbd5e1;">
                                Si vous n'avez pas demandé ce code, vous pouvez ignorer cet e-mail en toute sécurité.
                                Quelqu'un a peut-être tapé votre adresse par erreur.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0"
                    style="max-width: 480px; margin-top: 20px;">
                    <tr>
                        <td align="center" style="font-size: 12px; color: #94a3b8;">
                            &copy; 2026 MyIntern. Tous droits réservés.
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>

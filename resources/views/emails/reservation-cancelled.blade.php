<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation expirée</title>
</head>
<body style="margin:0;padding:0;background:#f6f0e4;font-family:Arial,Helvetica,sans-serif;color:#2a2620">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f0e4;padding:30px 15px">
        <tr>
            <td align="center">

                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.08);max-width:600px">

                    <!-- Header -->
                    <tr>
                        <td style="background:#3d4a28;padding:35px 30px;text-align:center;color:#fff">
                            <h1 style="margin:0;font-size:28px;font-weight:bold">🍅 Aux 4 Saisons</h1>
                            <p style="margin:8px 0 0;color:#ece2cd;font-size:14px">Votre primeur de quartier à Sedan</p>
                        </td>
                    </tr>

                    <!-- Bandeau d'alerte -->
                    <tr>
                        <td style="background:#c1502e;padding:14px 30px;color:#fff;text-align:center;font-weight:bold;font-size:14px">
                            ⏱️ RÉSERVATION EXPIRÉE
                        </td>
                    </tr>

                    <!-- Contenu -->
                    <tr>
                        <td style="padding:35px 30px">

                            <h2 style="margin:0 0 12px;color:#3d4a28;font-size:22px">Bonjour {{ $reservation->prenom }},</h2>

                            <p style="margin:0 0 18px;font-size:15px;line-height:1.6">
                                Votre réservation chez <strong>Aux 4 Saisons</strong> n'a pas été confirmée dans le délai imparti (3 heures), elle a donc été automatiquement annulée pour libérer le stock pour d'autres clients.
                            </p>

                            <div style="background:#f6f0e4;border-radius:12px;padding:22px;margin:25px 0">
                                <h3 style="margin:0 0 12px;color:#3d4a28;font-size:16px">📋 Détails de la réservation annulée</h3>
                                <table role="presentation" width="100%" cellpadding="5" cellspacing="0" style="font-size:14px">
                                    <tr>
                                        <td style="color:#6b6453;width:40%"><strong>Panier :</strong></td>
                                        <td style="color:#2a2620">{{ $panier->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Date de retrait :</strong></td>
                                        <td style="color:#2a2620">{{ \Carbon\Carbon::parse($reservation->pickup_date)->locale('fr')->translatedFormat('l j F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Quantité :</strong></td>
                                        <td style="color:#2a2620">{{ $reservation->quantity }} panier(s)</td>
                                    </tr>
                                </table>
                            </div>

                            <p style="margin:18px 0;font-size:15px;line-height:1.6">
                                Pas de souci : si vous souhaitez toujours commander, vous pouvez refaire une réservation à tout moment sur notre site. <strong>Pensez cette fois à confirmer rapidement</strong> en cliquant sur le lien que vous recevrez par email !
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:30px 0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/panier-du-jour') }}"
                                           style="display:inline-block;background:#3d4a28;color:#f6f0e4;padding:16px 36px;border-radius:44px;text-decoration:none;font-weight:bold;font-size:16px">
                                            🔄 Faire une nouvelle réservation
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:30px 0 0;font-size:13px;color:#6b6453;font-style:italic">
                                À très vite,<br>
                                <strong style="color:#3d4a28">L'équipe Aux 4 Saisons</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#4a2d44;padding:20px 30px;text-align:center;color:#ece2cd;font-size:12px">
                            <p style="margin:0">© {{ date('Y') }} Aux 4 Saisons — Primeur à Sedan</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>

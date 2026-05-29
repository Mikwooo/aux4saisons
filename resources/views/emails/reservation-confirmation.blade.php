<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmez votre réservation</title>
</head>
<body style="margin:0;padding:0;background:#f6f0e4;font-family:Arial,Helvetica,sans-serif;color:#2a2620">

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f0e4;padding:30px 15px">
        <tr>
            <td align="center">

                <!-- Conteneur principal -->
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.08);max-width:600px">

                    <!-- En-tête vert olive -->
                    <tr>
                        <td style="background:#3d4a28;padding:35px 30px;text-align:center;color:#fff">
                            <h1 style="margin:0;font-size:28px;font-weight:bold;letter-spacing:-.01em">🍅 Aux 4 Saisons</h1>
                            <p style="margin:8px 0 0;color:#ece2cd;font-size:14px">Votre primeur de quartier à Sedan</p>
                        </td>
                    </tr>

                    <!-- Bandeau d'alerte action requise -->
                    <tr>
                        <td style="background:#c1502e;padding:14px 30px;color:#fff;text-align:center;font-weight:bold;font-size:14px;letter-spacing:.03em">
                            ⚠️ ACTION REQUISE — CONFIRMEZ VOTRE RÉSERVATION
                        </td>
                    </tr>

                    <!-- Contenu principal -->
                    <tr>
                        <td style="padding:35px 30px">

                            <h2 style="margin:0 0 12px;color:#3d4a28;font-size:22px">Bonjour {{ $reservation->prenom }},</h2>

                            <p style="margin:0 0 18px;font-size:15px;line-height:1.6">
                                Merci pour votre réservation chez <strong>Aux 4 Saisons</strong> !<br>
                                Pour la valider définitivement, <strong>cliquez sur le bouton ci-dessous</strong>.
                            </p>

                            <!-- Bouton de confirmation -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:25px 0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/reservation/confirmer/' . $reservation->confirmation_token) }}"
                                           style="display:inline-block;background:#3d4a28;color:#f6f0e4;padding:16px 36px;border-radius:44px;text-decoration:none;font-weight:bold;font-size:16px">
                                            ✓ Confirmer ma réservation
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:18px 0;font-size:13px;color:#6b6453;text-align:center">
                                Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                                <span style="word-break:break-all;color:#3d4a28;font-size:12px">{{ url('/reservation/confirmer/' . $reservation->confirmation_token) }}</span>
                            </p>

                            <!-- Récapitulatif de la réservation -->
                            <div style="background:#f6f0e4;border-radius:12px;padding:22px;margin-top:30px">
                                <h3 style="margin:0 0 15px;color:#3d4a28;font-size:17px;border-bottom:2px solid #ece2cd;padding-bottom:10px">
                                    📋 Récapitulatif de votre réservation
                                </h3>

                                <table role="presentation" width="100%" cellpadding="6" cellspacing="0" style="font-size:14px">
                                    <tr>
                                        <td style="color:#6b6453;width:40%"><strong>Panier :</strong></td>
                                        <td style="color:#2a2620">{{ $panier->title }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Date de retrait :</strong></td>
                                        <td style="color:#2a2620">{{ \Carbon\Carbon::parse($reservation->pickup_date)->locale('fr')->translatedFormat('l j F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Créneau :</strong></td>
                                        <td style="color:#2a2620">{{ $reservation->pickup_slot }}</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Quantité :</strong></td>
                                        <td style="color:#2a2620">{{ $reservation->quantity }} panier(s)</td>
                                    </tr>
                                    <tr>
                                        <td style="color:#6b6453"><strong>Prix total :</strong></td>
                                        <td style="color:#c1502e;font-weight:bold;font-size:16px">{{ number_format($panier->price * $reservation->quantity, 2, ',', ' ') }} €</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Adresse de retrait -->
                            <div style="margin-top:25px;padding:18px;background:#fff;border:1.5px solid #ece2cd;border-radius:12px">
                                <p style="margin:0 0 8px;font-weight:bold;color:#3d4a28;font-size:14px">📍 Lieu de retrait</p>
                                <p style="margin:0;font-size:13px;color:#6b6453;line-height:1.5">
                                    <strong>Aux 4 Saisons</strong><br>
                                    Sedan (08200), Ardennes<br>
                                    Le paiement se fait sur place lors du retrait.
                                </p>
                            </div>

                            <p style="margin:30px 0 0;font-size:13px;color:#6b6453;font-style:italic">
                                À très vite,<br>
                                <strong style="color:#3d4a28">L'équipe Aux 4 Saisons</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#4a2d44;padding:20px 30px;text-align:center;color:#ece2cd;font-size:12px">
                            <p style="margin:0 0 6px">© {{ date('Y') }} Aux 4 Saisons — Primeur à Sedan</p>
                            <p style="margin:0;color:#a89999">Si vous n'êtes pas à l'origine de cette réservation, ignorez simplement ce message.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>

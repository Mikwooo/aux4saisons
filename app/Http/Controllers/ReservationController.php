<?php

namespace App\Http\Controllers;

use App\Models\DailyBasket;
use App\Models\Reservation;
use App\Mail\ReservationConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    /**
     * Affiche le panier du jour + le formulaire de réservation
     */
    public function show()
    {
        $panierDuJour = DailyBasket::where('is_active', true)
            ->orderBy('date', 'desc')
            ->first();

        return view('panier.show', [
            'panierDuJour' => $panierDuJour,
        ]);
    }

    /**
     * Enregistre une nouvelle réservation et envoie l'email de confirmation
     */
    public function store(Request $request)
    {
        // 1. Récupération du panier concerné
        $panier = DailyBasket::findOrFail($request->daily_basket_id);

        // 2. Validation des données du formulaire
        $donnees = $request->validate([
            'daily_basket_id' => ['required', 'exists:daily_baskets,id'],
            'prenom'    => ['required', 'string', 'max:255'],
            'nom'       => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:20'],
            'email'     => ['required', 'email:rfc,dns', 'max:255'],
            'quantity'  => ['required', 'integer', 'min:1', 'max:2'],
            'pickup_slot' => ['required', 'string'],
            'message'   => ['nullable', 'string', 'max:1000'],
        ], [
            'prenom.required'    => 'Le prénom est obligatoire.',
            'nom.required'       => 'Le nom est obligatoire.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'email.required'     => 'L\'email est obligatoire.',
            'email.email'        => 'L\'email n\'est pas valide.',
            'quantity.min'       => 'Vous devez réserver au moins 1 panier.',
            'quantity.max'       => 'Vous ne pouvez réserver que 2 paniers maximum.',
            'pickup_slot.required' => 'Veuillez choisir un créneau de retrait.',
        ]);

        // 3. Anti-spam : limiter les réservations par email
        $resasRecentes = Reservation::where('email', $request->email)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($resasRecentes >= 3) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Vous avez déjà effectué plusieurs réservations récemment. Merci de réessayer demain ou de nous contacter directement.']);
        }

        // 4. Vérification métier : assez de stock ?
        if ($request->quantity > $panier->remainingStock()) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => 'Il ne reste que ' . $panier->remainingStock() . ' panier(s) disponible(s).']);
        }

        // 5. Préparation des données + génération du token de confirmation
        $donnees['pickup_date']         = $panier->date;
        $donnees['status']              = 'en_attente';
        $donnees['user_id']             = auth()->id();
        $donnees['confirmation_token']  = Str::random(64);

        // 6. Création de la réservation
        $reservation = Reservation::create($donnees);

        // 7. Envoi de l'email de confirmation avec lien magique
        try {
            Mail::to($reservation->email)->send(new ReservationConfirmation($reservation, $panier));
        } catch (\Exception $e) {
            // En cas d'échec d'envoi, on log mais on ne bloque pas la réservation
            \Log::error('Échec envoi email réservation #' . $reservation->id . ' : ' . $e->getMessage());
        }

        // 8. Redirection avec message
        return redirect()
            ->route('panier.show')
            ->with('success', 'Votre réservation a été enregistrée ! Un email vient de vous être envoyé. Cliquez sur le lien qu\'il contient pour la confirmer définitivement.');
    }

    /**
     * Confirme une réservation via le lien magique reçu par email
     */
    public function confirm(string $token)
    {
        $reservation = Reservation::where('confirmation_token', $token)->first();

        // Token invalide ou réservation introuvable
        if (! $reservation) {
            return view('reservations.confirmation-result', [
                'success' => false,
                'message' => 'Ce lien de confirmation n\'est pas valide ou a déjà été utilisé.',
            ]);
        }

        // Déjà confirmée
        if ($reservation->confirmed_at !== null) {
            return view('reservations.confirmation-result', [
                'success' => true,
                'message' => 'Votre réservation était déjà confirmée. À très vite !',
                'reservation' => $reservation,
                'alreadyConfirmed' => true,
            ]);
        }

        // Confirmation effective
        $reservation->confirmed_at = now();
        $reservation->status = 'confirmee';
        $reservation->save();

        return view('reservations.confirmation-result', [
            'success' => true,
            'message' => 'Votre réservation est confirmée ! Nous vous attendons pour le retrait.',
            'reservation' => $reservation,
        ]);
    }
}

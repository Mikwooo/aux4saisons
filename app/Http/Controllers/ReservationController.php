<?php

namespace App\Http\Controllers;

use App\Models\DailyBasket;
use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    // Affiche le panier du jour + le formulaire de réservation
    public function show()
    {
        $panierDuJour = DailyBasket::where('is_active', true)
            ->orderBy('date', 'desc')
            ->first();

        return view('panier.show', [
            'panierDuJour' => $panierDuJour,
        ]);
    }

    public function store(Request $request)
    {
        // 1. On récupère le panier concerné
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

        // 3. Protection anti-spam : limiter les réservations par email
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

        // 5. On complète les données et on enregistre
        $donnees['pickup_date'] = $panier->date;
        $donnees['status'] = 'en_attente';
        $donnees['user_id'] = auth()->id(); // null si pas connecté

        Reservation::create($donnees);

        // 6. Redirection avec message de confirmation
        return redirect()
            ->route('panier.show')
            ->with('success', 'Votre réservation a bien été enregistrée ! Nous vous attendons pour le retrait.');
    }
}
<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\DailyBasket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;
    public DailyBasket $panier;

    /**
     * Constructeur : on reçoit la réservation et le panier
     */
    public function __construct(Reservation $reservation, DailyBasket $panier)
    {
        $this->reservation = $reservation;
        $this->panier = $panier;
    }

    /**
     * Définit l'enveloppe de l'email (sujet, expéditeur)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmez votre réservation chez Aux 4 Saisons 🍅',
        );
    }

    /**
     * Définit le contenu : la vue Blade à utiliser
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-confirmation',
        );
    }

    /**
     * Aucune pièce jointe pour l'instant
     */
    public function attachments(): array
    {
        return [];
    }
}

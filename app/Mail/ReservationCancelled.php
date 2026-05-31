<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\DailyBasket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;
    public DailyBasket $panier;

    public function __construct(Reservation $reservation, DailyBasket $panier)
    {
        $this->reservation = $reservation;
        $this->panier = $panier;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre réservation Aux 4 Saisons a expiré',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-cancelled',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

<?php

namespace Tests\Feature;

use App\Mail\ReservationConfirmation;
use App\Models\DailyBasket;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TEST 1 — Une réservation valide est bien enregistrée en base.
     *
     * Vérifie que le formulaire fonctionne et que la résa apparaît
     * dans la table avec les bonnes infos.
     */
    public function test_une_reservation_valide_est_enregistree(): void
    {
        // ARRANGER : on prépare un panier disponible
        Mail::fake(); // on intercepte les emails (rien ne part vraiment)
        $panier = DailyBasket::factory()->create(['stock' => 10]);

        // AGIR : le visiteur soumet le formulaire
        $response = $this->post('/panier-du-jour', [
            'daily_basket_id' => $panier->id,
            'prenom'          => 'Mikail',
            'nom'             => 'Cildir',
            'telephone'       => '0612345678',
            'email'           => 'mikail@test.fr',
            'quantity'        => 1,
            'pickup_slot'     => '9h - 11h',
        ]);

        // VÉRIFIER : la résa est en base avec les bonnes infos
        $response->assertRedirect(); // a redirigé après envoi
        $this->assertDatabaseHas('reservations', [
            'email'    => 'mikail@test.fr',
            'prenom'   => 'Mikail',
            'nom'      => 'Cildir',
            'quantity' => 1,
            'status'   => 'en_attente',
        ]);
    }

    /**
     * TEST 2 — Une réservation déclenche bien l'envoi d'un email de confirmation.
     *
     * Vérifie que ton système email tente bien d'envoyer le mail
     * (sans vraiment l'envoyer, grâce à Mail::fake()).
     */
    public function test_une_reservation_envoie_un_email_de_confirmation(): void
    {
        Mail::fake();
        $panier = DailyBasket::factory()->create(['stock' => 10]);

        $this->post('/panier-du-jour', [
            'daily_basket_id' => $panier->id,
            'prenom'          => 'Mikail',
            'nom'             => 'Cildir',
            'telephone'       => '0612345678',
            'email'           => 'mikail@test.fr',
            'quantity'        => 1,
            'pickup_slot'     => '9h - 11h',
        ]);

        // Vérifier qu'un email de type ReservationConfirmation est parti
        Mail::assertSent(ReservationConfirmation::class, function ($mail) {
            return $mail->hasTo('mikail@test.fr');
        });
    }

    /**
     * TEST 3 — L'anti-spam bloque la 4e réservation du même email/24h.
     *
     * Vérifie ta protection contre le spam métier : un visiteur ne peut
     * pas réserver plus de 3 fois en 24h avec le même email.
     */
    public function test_un_email_ne_peut_pas_faire_plus_de_3_reservations_par_jour(): void
    {
        Mail::fake();
        $panier = DailyBasket::factory()->create(['stock' => 100]);

        // ARRANGER : on simule 3 résa déjà existantes pour cet email
        Reservation::factory()->count(3)->create([
            'email'           => 'spammer@test.fr',
            'daily_basket_id' => $panier->id,
        ]);

        // AGIR : on tente une 4e résa avec ce même email
        $response = $this->post('/panier-du-jour', [
            'daily_basket_id' => $panier->id,
            'prenom'          => 'Spam',
            'nom'             => 'Spam',
            'telephone'       => '0612345678',
            'email'           => 'spammer@test.fr',
            'quantity'        => 1,
            'pickup_slot'     => '9h - 11h',
        ]);

        // VÉRIFIER : la 4e a été rejetée (erreur sur le champ email)
        $response->assertSessionHasErrors('email');

        // Et il y a toujours seulement 3 résa pour cet email (pas 4)
        $this->assertEquals(3, Reservation::where('email', 'spammer@test.fr')->count());
    }

    /**
     * TEST 4 — Un client non-admin ne peut PAS accéder au back-office.
     *
     * Vérifie ta sécurité : seul un user avec role='admin' accède à /admin.
     * Un client normal connecté reçoit un 403.
     */
    public function test_un_client_normal_ne_peut_pas_acceder_a_admin(): void
    {
        // ARRANGER : on crée un utilisateur normal (role par défaut = 'client')
        $client = User::factory()->create(['role' => 'client']);

        // AGIR : il essaie d'accéder au back-office
        $response = $this->actingAs($client)->get('/admin');

        // VÉRIFIER : accès refusé (Filament renvoie 403)
        $response->assertForbidden(); // équivalent à assertStatus(403)
    }
}

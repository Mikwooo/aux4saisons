<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Mail\ReservationCancelled;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CancelExpiredReservations extends Command
{
    /**
     * Nom et signature de la commande
     */
    protected $signature = 'reservations:auto-cancel
                            {--hours=3 : Nombre nombre d heures au-dela duquel une reservation non confirmee est annulee}
                            {--dry : Mode test, mode test, n effectue pas reellement les annulations}';

    /**
     * Description (apparaît dans php artisan list)
     */
    protected $description = 'Annule automatiquement les réservations non confirmées par email depuis trop longtemps';

    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $dryRun = $this->option('dry');

        $this->info("Recherche des réservations non confirmées depuis plus de {$hours}h...");

        // On cherche les réservations qui sont :
        // - en statut "en_attente"
        // - PAS encore confirmées par email (confirmed_at null)
        // - créées il y a plus de {$hours} heures
        $expirees = Reservation::where('status', 'en_attente')
            ->whereNull('confirmed_at')
            ->where('created_at', '<=', now()->subHours($hours))
            ->with('dailyBasket')
            ->get();

        if ($expirees->isEmpty()) {
            $this->info('Aucune réservation à annuler. Tout est à jour ✓');
            return self::SUCCESS;
        }

        $this->info("Trouvé {$expirees->count()} réservation(s) à annuler.");

        if ($dryRun) {
            $this->warn('Mode --dry activé : aucune modification effective.');
            foreach ($expirees as $resa) {
                $this->line("  → [{$resa->id}] {$resa->prenom} {$resa->nom} ({$resa->email}) — créée le {$resa->created_at->format('d/m/Y H:i')}");
            }
            return self::SUCCESS;
        }

        $cancelled = 0;
        $emailsSent = 0;
        $emailsFailed = 0;

        foreach ($expirees as $resa) {
            try {
                // 1. Annulation de la réservation
                $resa->status = 'annulee';
                $resa->save();
                $cancelled++;

                // 2. Email d'avertissement au client
                if ($resa->email && $resa->dailyBasket) {
                    try {
                        Mail::to($resa->email)->send(new ReservationCancelled($resa, $resa->dailyBasket));
                        usleep(300000); // 300 ms de pause pour respecter le rate limit Mailtrap
                        $emailsSent++;
                    } catch (\Exception $e) {
                        Log::warning("Échec envoi email d'annulation pour réservation #{$resa->id} : " . $e->getMessage());
                        $emailsFailed++;
                    }
                }

                $this->line("  ✓ Réservation #{$resa->id} annulée — {$resa->prenom} {$resa->nom}");
            } catch (\Exception $e) {
                Log::error("Erreur annulation réservation #{$resa->id} : " . $e->getMessage());
                $this->error("  ✗ Erreur sur la réservation #{$resa->id} : " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("=== Résumé ===");
        $this->info("Réservations annulées : {$cancelled}");
        $this->info("Emails envoyés       : {$emailsSent}");
        if ($emailsFailed > 0) {
            $this->warn("Emails échoués       : {$emailsFailed}");
        }

        return self::SUCCESS;
    }
}

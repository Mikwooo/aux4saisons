<?php

namespace App\Http\Controllers;

use App\Models\DailyBasket;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Le panier du jour actif le plus récent
        $panierDuJour = DailyBasket::where('is_active', true)
            ->orderBy('date', 'desc')
            ->first();

        // Les produits mis en avant et disponibles (max 4 pour l'accueil)
        $produitsSaison = Product::with('category')
            ->where('is_available', true)
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        // Si aucun produit "mis en avant", on prend les 4 derniers disponibles
        if ($produitsSaison->isEmpty()) {
            $produitsSaison = Product::with('category')
                ->where('is_available', true)
                ->latest()
                ->take(4)
                ->get();
        }

        return view('accueil', [
            'panierDuJour' => $panierDuJour,
            'produitsSaison' => $produitsSaison,
        ]);
    }
}
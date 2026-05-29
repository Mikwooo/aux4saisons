<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // On part d'une requête de base : produits disponibles, avec leur catégorie
        $query = Product::with('category')->where('is_available', true);

        // Filtre par catégorie (ex: /produits?categorie=fruits)
        $categorieActive = $request->query('categorie');

        if ($categorieActive && $categorieActive !== 'tous') {
            if ($categorieActive === 'saison') {
                $query->where('is_seasonal', true);
            } elseif ($categorieActive === 'promos') {
                $query->where('is_featured', true);
            } else {
                // Filtre via le slug de la catégorie liée
                $query->whereHas('category', function ($q) use ($categorieActive) {
                    $q->where('slug', $categorieActive);
                });
            }
        }

        $produits = $query->latest()->get();

        // Toutes les catégories pour construire la barre de filtres
        $categories = Category::orderBy('name')->get();

        return view('produits.index', [
            'produits' => $produits,
            'categories' => $categories,
            'categorieActive' => $categorieActive ?? 'tous',
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Affiche la page contact
    public function show()
    {
        return view('contact');
    }

    // Enregistre le message
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom'     => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email:rfc,dns', 'max:255'],
            'sujet'   => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'nom.required'     => 'Le nom est obligatoire.',
            'email.required'   => 'L\'email est obligatoire.',
            'email.email'      => 'L\'email n\'est pas valide.',
            'message.required' => 'Le message ne peut pas être vide.',
        ]);

        ContactMessage::create($donnees);

        return redirect()
            ->route('contact.show')
            ->with('success', 'Votre message a bien été envoyé ! Nous vous répondrons rapidement.');
    }
}
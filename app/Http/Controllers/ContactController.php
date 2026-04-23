<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message; // On importe le modèle

class ContactController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();
        return view('messages.index', compact('messages'));
    }

    public function submit(Request $request)
    {
        $donneesValidees = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // ENREGISTREMENT DANS LA BASE DE DONNÉES
        Message::create($donneesValidees);

        return redirect()->route('home')->with('success', 'Votre message a été envoyé avec succès !');
    }
}

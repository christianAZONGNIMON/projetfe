<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Groupe;
use Illuminate\Support\Facades\Auth;

class MessagerieController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $groupes = collect();

        // Si c'est un étudiant, on trouve son groupe
        if ($user->role === 'etudiant') {
            $groupes = Groupe::where('chef_id', $user->id)
                ->orWhereHas('etudiants', function($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->get();
        } else { 
            // Si c'est l'encadrant, on récupère tous les groupes qu'il encadre
            $groupes = Groupe::where('encadrant_id', $user->id)->get();
        }

        // Récupérer le groupe sélectionné (par défaut le premier)
        $selectedGroupeId = $request->query('groupe_id', $groupes->first()->id ?? null);
        $messages = collect();

        if ($selectedGroupeId) {
            // Récupérer tous les messages du groupe avec l'expéditeur
            $messages = Message::where('groupe_id', $selectedGroupeId)
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();
        }

        return view('Etudiant.messagerie', compact('groupes', 'messages', 'selectedGroupeId'));
    }

    public function store(Request $request)
{
    // 1. Validation
    $request->validate([
        'groupe_id' => 'required|exists:groupes,id',
        'contient'  => 'required|string',
    ]);

    // 2. Enregistrement
    Message::create([
        'sender_id' => Auth::id(),
        'groupe_id' => $request->groupe_id,
        'contient'  => $request->contient,
    ]);

    // 3. Redirection dynamique vers la page d'où provient l'envoi
    return redirect()->back()->with('success', 'Message envoyé avec succès !');
}
}
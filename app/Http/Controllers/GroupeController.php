<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $monGroupe = $user->groupe;
        $invitationGroupe = $user->invitationGroupe;

        // Récupérer la liste des étudiants sans groupe pour le formulaire d'invitation
        $etudiantsLibres = User::where('role', 'etudiant')
                            ->where('id', '!=', $user->id)
                            ->whereNull('groupe_id')
                            ->get();

        return view('etudiant.groupe', compact('monGroupe', 'invitationGroupe', 'etudiantsLibres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();

        if ($user->groupe_id) {
            return back()->with('error', 'Vous appartenez déjà à un groupe.');
        }

        $groupe = Groupe::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'chef_id' => $user->id,
        ]);

        $user->update(['groupe_id' => $groupe->id]);

        return back()->with('success', 'Groupe créé avec succès.');
    }

    public function inviter(Request $request)
    {
        $request->validate([
            'invite_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $etudiantInvite = User::findOrFail($request->invite_id);

        $etudiantInvite->update([
            'invitation_groupe_id' => $user->groupe_id
        ]);

        return back()->with('success', 'Invitation envoyée avec succès.');
    }

    public function accepterInvitation()
    {
        $user = Auth::user();

        if ($user->invitation_groupe_id) {
            $user->update([
                'groupe_id' => $user->invitation_groupe_id,
                'invitation_groupe_id' => null
            ]);

            // Verrouiller le groupe une fois le membre accepté
            $user->groupe->update(['statut' => 'verrouille']);
        }

        return back()->with('success', 'Vous avez rejoint le groupe !');
    }

    public function refuserInvitation()
    {
        $user = Auth::user();
        $user->update(['invitation_groupe_id' => null]);

        return back()->with('success', 'Invitation refusée.');
    }
}
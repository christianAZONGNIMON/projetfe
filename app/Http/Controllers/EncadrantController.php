<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sujet;
use App\Models\Groupe;
use App\Models\Livrable;
use App\Models\Notification;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EncadrantController extends Controller
{
    /**
     * Tableau de bord de l'enseignant / encadrant.
     */
    public function dashboard()
{
    $user = Auth::user();

    // Récupération des groupes suivis par cet encadrant
    $groupes = Groupe::where('encadrant_id', $user->id)->get();

    // Statistiques des sujets créés par l'encadrant
    $sujetsDispo = Sujet::where('encadrant_id', $user->id)
                        ->where('statut', 'disponible')
                        ->count();

    $sujetsNonDispo = Sujet::where('encadrant_id', $user->id)
                           ->where('statut', 'occupe')
                           ->count();

    $sujetsEnAttente = Sujet::where('encadrant_id', $user->id)
                            ->where('statut', 'en_attente')
                            ->count();

    $sujetsCount = $sujetsDispo + $sujetsNonDispo + $sujetsEnAttente;

    $livrablesDeposes = class_exists('App\Models\Livrable') 
        ? Livrable::whereIn('groupe_id', $groupes->pluck('id'))->where('statut', 'depose')->count()
        : 0;

    $livrablesBloques = class_exists('App\Models\Livrable') 
        ? Livrable::whereIn('groupe_id', $groupes->pluck('id'))->where('statut', 'bloque')->count()
        : 0;

    $notifications = Notification::whereIn('cible', ['enseignant', 'encadrant', 'tous', 'enseignants', 'tout_le_monde'])
                                  ->latest()
                                  ->get();

    $prochainEvenement = Event::where('date_debut', '>=', Carbon::now())
        ->orderBy('date_debut', 'asc')
        ->first();

    if ($prochainEvenement) {
        $dateEvt = Carbon::parse($prochainEvenement->date_debut);
        $prochainEvenement->date_formatted = $dateEvt->format('d/m/Y à H:i');
        $prochainEvenement->delai = $dateEvt->diffForHumans();
    }

    return view('Encadrant.dashboard', compact(
        'groupes', 
        'sujetsCount', 
        'sujetsDispo', 
        'sujetsNonDispo', 
        'sujetsEnAttente',
        'livrablesDeposes',
        'livrablesBloques',
        'notifications', 
        'prochainEvenement'
    ));
}

    /**
     * Afficher le calendrier des événements.
     */
    public function calendrier()
    {
        $evenements = Event::orderBy('date_debut', 'asc')->get();
        return view('Encadrant.calendrier', compact('evenements'));
    }

    /**
     * Afficher la liste des notifications.
     */
    public function notifications()
    {
        $notifications = Notification::whereIn('cible', ['enseignant', 'encadrant', 'tous', 'enseignants', 'tout_le_monde'])
            ->latest()
            ->paginate(10);

        return view('Encadrant.notifications', compact('notifications'));
    }

    /**
     * Afficher la liste des sujets proposés par l'encadrant connecté.
     */
    public function sujets()
    {
        $user = Auth::user();

        // Récupère uniquement les sujets rattachés à l'ID de l'enseignant connecté
        $sujets = Sujet::where('encadrant_id', $user->id)
                       ->orWhere('user_id', $user->id)
                       ->latest()
                       ->get();

        return view('Encadrant.sujets', compact('sujets'));
    }

    /**
     * Enregistrer un nouveau sujet proposé par l'encadrant.
     */
    public function storeSujet(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Sujet::create([
            'titre'        => $request->titre,
            'description'  => $request->description,
            'encadrant_id' => Auth::id(), // Enregistre l'ID de l'enseignant connecté
            'statut'       => 'en_attente',
        ]);

        return redirect()->back()->with('success', 'Le sujet a été proposé avec succès !');
    }

    /**
     * Afficher la liste des groupes encadrés par l'enseignant connecté.
     */
   public function groupes()
{
    $groupes = Groupe::with(['chef', 'etudiants', 'sujet'])
                     ->where('encadrant_id', auth()->id())
                     ->get();

    return view('Encadrant.groupe', compact('groupes'));
}
// Validation ou rejet d'un livrable par l'encadrant
public function evaluerLivrable(Request $request, $id)
{
    $request->validate([
        'statut' => 'required|in:valide,refuse,bloque',
        'commentaire' => 'nullable|string',
    ]);

    $livrable = Livrable::findOrFail($id);
    $livrable->update([
        'statut' => $request->statut,
        'commentaire_encadrant' => $request->commentaire,
    ]);

    return redirect()->back()->with('success', 'Statut du livrable mis à jour !');
}
}
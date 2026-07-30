<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Sujet;
use App\Models\Groupe;
use App\Models\User;
use App\Models\Event;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Afficher le tableau de bord de l'étudiant avec ses notifications et événements.
     */
    public function dashboard()
    {
        $notifications = Notification::whereIn('cible', ['etudiant', 'etudiants', 'tous', 'tout_le_monde'])
                                     ->latest()
                                     ->take(5)
                                     ->get();

        $events = Event::where('date_debut', '>=', Carbon::now())
                        ->orderBy('date_debut', 'asc')
                        ->get();

        $prochainEvenement = Event::where('date_debut', '>=', Carbon::now())
                                  ->orderBy('date_debut', 'asc')
                                  ->first();

        if ($prochainEvenement) {
            $dateEvt = Carbon::parse($prochainEvenement->date_debut);
            $prochainEvenement->date_formatted = $dateEvt->format('d/m/Y à H:i');
            $prochainEvenement->delai = $dateEvt->diffForHumans();
        }

        return view('etudiant.dashboard', compact('notifications', 'events', 'prochainEvenement'));
    }

    /**
     * Afficher la liste des sujets disponibles pour l'étudiant.
     */
    public function sujets()
    {
        $sujets = Sujet::with('encadrant')
            ->where('statut', 'disponible')
            ->latest()
            ->get();

        return view('etudiant.sujets', compact('sujets'));
    }

    /**
     * Choix/Postulation d'un sujet par le groupe de l'étudiant.
     */
    public function choisirSujet(Request $request, $id)
    {
        $user = Auth::user();
        $groupe = $user->groupe;

        if (!$groupe) {
            return redirect()->back()->with('error', "Vous devez faire partie d'un groupe pour choisir un sujet.");
        }

        if ($groupe->sujet_id) {
            return redirect()->back()->with('error', "Votre groupe a déjà choisi un sujet.");
        }

        $sujet = Sujet::findOrFail($id);

        if ($sujet->statut !== 'disponible') {
            return redirect()->back()->with('error', "Ce sujet a déjà été choisi par un autre groupe.");
        }

        // Attribution du sujet ET de l'encadrant du sujet au groupe
        $groupe->update([
            'sujet_id'      => $sujet->id,
            'enseignant_id' => $sujet->user_id ?? $sujet->encadrant_id, // L'ID de l'enseignant qui a créé le sujet
        ]);

        $sujet->update(['statut' => 'occupe']);

        return redirect()->back()->with('success', "Votre groupe a choisi ce sujet avec succès !");
    }

    /**
     * Formulaire de création de groupe.
     */
    public function createGroupe()
    {
        $user = Auth::user();

        if ($user->groupe_id) {
            return redirect()->back()->with('error', "Vous faites déjà partie d'un groupe.");
        }

        $sujetsDisponibles = Sujet::where('statut', 'disponible')->get();

        $etudiantsSansGroupe = User::where('role', 'etudiant')
                                   ->where('id', '!=', $user->id)
                                   ->whereNull('groupe_id')
                                   ->get();

        return view('etudiant.groupes.create', compact('sujetsDisponibles', 'etudiantsSansGroupe'));
    }

    /**
     * Enregistrer la création du groupe.
     */
    public function storeGroupe(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string|max:255|unique:groupes,nom',
            'sujet_id'      => 'nullable|exists:sujets,id',
            'coequipier_id' => 'nullable|exists:users,id',
        ]);

        $createur = Auth::user();

        // Récupérer l'ID de l'encadrant si un sujet est choisi
        $enseignantId = null;
        if ($request->filled('sujet_id')) {
            $sujet = Sujet::find($request->sujet_id);
            if ($sujet) {
                $enseignantId = $sujet->user_id ?? $sujet->encadrant_id;
                $sujet->update(['statut' => 'occupe']);
            }
        }

        // Création du groupe avec liaison automatique à l'encadrant du sujet
        $groupe = Groupe::create([
            'nom'           => $request->nom,
            'chef_id'       => $createur->id,
            'sujet_id'      => $request->sujet_id,
            'enseignant_id' => $enseignantId,
        ]);

        // Associer le créateur au groupe
        $createur->update(['groupe_id' => $groupe->id]);

        // Associer le coéquipier au groupe si sélectionné
        if ($request->filled('coequipier_id')) {
            User::where('id', $request->coequipier_id)->update(['groupe_id' => $groupe->id]);
        }

        return redirect()->route('etudiant.groupe')->with('success', 'Groupe créé avec succès !');
    }

    public function calendrier()
    {
        $events = Event::orderBy('date_debut', 'asc')->get();
        return view('etudiant.calendrier', compact('events'));
    }

    /**
     * Afficher toutes les notifications destinées à l'étudiant.
     */
    public function notifications()
    {
        $notifications = Notification::whereIn('cible', ['etudiant', 'etudiants', 'tous', 'tout_le_monde'])
                                     ->latest()
                                     ->get();

        return view('etudiant.notifications', compact('notifications'));
    }

    /**
     * Afficher la page des livrables de l'étudiant.
     */
    public function livrables()
    {
        return view('etudiant.livrables');
    }

    /**
     * Afficher la messagerie de l'étudiant.
     */
    public function messagerie()
    {
        return view('etudiant.messagerie');
    }

    /**
     * Afficher la page "Mon Groupe" (ou rediriger vers la création si l'étudiant n'a pas de groupe).
     */
    public function groupe()
    {
        $user = Auth::user();

        if (!$user->groupe_id) {
            return redirect()->route('etudiant.groupe.create');
        }

        $groupe = Groupe::with(['etudiants', 'sujet', 'encadrant'])->find($user->groupe_id);

        return view('etudiant.groupes.create', compact('groupe'));
    }
    // Envoi d'un livrable par l'étudiant
public function storeLivrable(Request $request)
{
    $request->validate([
        'titre' => 'required|string|max:255',
        'fichier' => 'required|file|mimes:pdf,docx,zip,rar|max:10240', // Max 10 Mo
    ]);

    $user = auth()->user();
    
    // Vérifie si l'étudiant appartient à un groupe
    if (!$user->groupe_id) {
        return redirect()->back()->with('error', 'Vous devez faire partie d\'un groupe pour déposer un livrable.');
    }

    // Sauvegarde du fichier dans storage/app/public/livrables
    $path = $request->file('fichier')->store('livrables', 'public');

    Livrable::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'fichier_path' => $path,
        'groupe_id' => $user->groupe_id,
        'etudiant_id' => $user->id,
        'statut' => 'depose',
    ]);

    return redirect()->back()->with('success', 'Livrable déposé avec succès !');
}
}
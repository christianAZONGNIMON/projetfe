<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Sujet;
use App\Models\Groupe;
use App\Models\User;
use App\Models\Event;
use App\Models\Notification;
use Carbon\Carbon;

class ChefController extends Controller
{
    // ==========================================
    // 1. DASHBOARD
    // ==========================================
    public function dashboard()
    {
        $totalSujets = Sujet::count();
        $totalPropositions = Sujet::where('statut', 'en_attente')->count();



        return view('chef departement.dashboard', compact(
            'totalSujets',
            'totalPropositions',

        ));
    }

    // ==========================================
    // 2. GESTION DES SUJETS
    // ==========================================
    public function sujets()
    {
        $sujets = Sujet::with(['encadrant', 'groupe'])->latest()->get();

        return view('chef departement.sujets.index', compact('sujets'));
    }

    public function validerSujet(Sujet $sujet)
    {
        $sujet->update(['statut' => 'disponible']);
        
        return back()->with('success', 'Sujet validé avec succès !');
    }

    public function refuserSujet(Sujet $sujet)
    {
        $sujet->update(['statut' => 'refuse']);
        
        return back()->with('error', 'Sujet refusé.');
    }

    // ==========================================
    // 3. GESTION DES ENSEIGNANTS
    // ==========================================
    public function enseignantsIndex()
    {
        $enseignants = User::where('role', 'encadrant')->latest()->get();

        return view('chef departement.enseignants.index', compact('enseignants'));
    }

    public function enseignantsCreate()
    {
        return view('chef departement.enseignants.create');
    }

    public function enseignantsStore(Request $request)
    {
        // 1. Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        // 2. Nettoyage de l'email
        $cleanEmail = strtolower(trim($request->email));

        // 3. Création de l'utilisateur encadrant
        User::create([
            'name'     => $request->name,
            'email'    => $cleanEmail,
            'password' => bcrypt($request->password),
            'role'     => 'encadrant',
        ]);

        return redirect()->route('chef departement.enseignants.index')
                         ->with('success', 'Enseignant ajouté avec succès !');
    }

    // ==========================================
    // 4. GESTION DES GROUPES
    // ==========================================
    public function groupesIndex()
    {
        $groupes = Groupe::with(['chef', 'etudiants', 'encadrant', 'sujet'])->get();
        $enseignants = User::where('role', 'encadrant')->get();

        return view('chef departement.groupes.index', compact('groupes', 'enseignants'));
    }

    public function attribuerEncadrant(Request $request, Groupe $groupe)
    {
        $request->validate([
            'enseignant_id' => 'required|exists:users,id',
        ]);

        $groupe->update([
            'enseignant_id' => $request->enseignant_id,
        ]);

        return back()->with('success', 'Encadrant attribué au groupe avec succès !');
    }

    // ==========================================
    // 5. CALENDRIER & ÉVÉNEMENTS
    // ==========================================
    public function calendrierIndex()
    {
        return view('chef departement.calendrier.index');
    }

    public function getEvents()
    {
        $events = Event::all()->map(function ($event) {
            return [
                'id'          => $event->id,
                'title'       => $event->titre,
                'start'       => Carbon::parse($event->date_debut)->toIso8601String(),
                'end'         => $event->date_fin ? Carbon::parse($event->date_fin)->toIso8601String() : null,
                'description' => $event->description,
                'type'        => $event->type,
                'color'       => '#3b82f6', // Couleur par défaut pour le calendrier
            ];
        });

        return response()->json($events);
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'date_debut'  => 'required|date',
            'date_fin'    => 'required|date|after_or_equal:date_debut',
            'type'        => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Event::create([
            'titre'       => $request->titre,
            'date_debut'  => $request->date_debut,
            'date_fin'    => $request->date_fin,
            'type'        => $request->type,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Événement ajouté avec succès au calendrier !');
    }

    // ==========================================
    // 6. NOTIFICATIONS
    // ==========================================
    public function notificationsIndex()
    {
        $notifications = Notification::latest()->get();
        $groupes = Groupe::all();

        return view('chef departement.notifications.index', compact('notifications', 'groupes'));
    }

    public function storeNotification(Request $request)
    {
        $request->validate([
            'titre'      => 'nullable|string|max:255',
            'message'    => 'required|string',
            'cible'      => 'required|string',
            'date_cible' => 'nullable|date',
        ]);

        Notification::create([
            'user_id'    => auth()->id(),
            'titre'      => $request->titre ?? 'Notification Générale',
            'message'    => $request->message,
            'cible'      => $request->cible,
            'date_cible' => $request->date_cible,
            'date_envoi' => now(),
        ]);

        return redirect()->back()->with('success', 'Notification envoyée avec succès !');
    }

    

}
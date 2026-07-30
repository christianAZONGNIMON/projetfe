<?php

namespace App\Http\Controllers;

use App\Models\Groupe;
use App\Models\Livrable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LivrableController extends Controller
{
    /**
     * Espace Étudiant : Liste et formulaire
     */
    public function indexEtudiant()
    {
        $user = Auth::user();

        // Récupération du groupe de l'étudiant
        $groupe = Groupe::where('id', $user->groupe_id)
            ->orWhere('chef_id', $user->id)
            ->first();

        // Récupération des livrables déposés par son groupe
        $livrables = $groupe 
            ? Livrable::where('groupe_id', $groupe->id)->latest()->get() 
            : collect();

        return view('etudiant.livrables', compact('livrables', 'groupe'));
    }

    /**
     * Dépôt d'un livrable par l'étudiant
     */
    public function store(Request $request)
    {
        // Validation assouplie pour éviter le blocage des types MIME sur Windows/Mac
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier'     => 'required|file|mimes:pdf,doc,docx,zip,rar,7z,txt|max:20480',
        ], [
            'fichier.required' => 'Veuillez sélectionner un fichier.',
            'fichier.mimes'    => 'Le fichier doit être au format PDF, DOC, DOCX, ZIP ou RAR.',
            'fichier.max'      => 'La taille du fichier ne doit pas dépasser 20 Mo.',
        ]);

        $user = Auth::user();

        $groupe = Groupe::where('id', $user->groupe_id)
            ->orWhere('chef_id', $user->id)
            ->first();

        if (!$groupe) {
            return redirect()->back()->with('error', 'Vous devez appartenir à un groupe pour ajouter un livrable.');
        }

        if ($request->hasFile('fichier')) {
            $path = $request->file('fichier')->store('livrables', 'public');

           Livrable::create([
              'titre'        => $request->titre,
              'fichier_path' => $path,
               'statut'       => 'déposé',
               'groupe_id'    => $groupe->id,
]);

            return redirect()->back()->with('success', 'Votre livrable a bien été soumis !');
        }

        return redirect()->back()->with('error', 'Erreur lors de l\'envoi du fichier.');
    }

    /**
     * Espace Encadrant : Consultation des livrables
     */
    public function indexEncadrant()
    {
        $encadrantId = Auth::id();

        // Récupérer tous les groupes suivis par l'encadrant
        $groupesIds = Groupe::where('encadrant_id', $encadrantId)->pluck('id');

        // Récupérer les livrables associés à ces groupes (uniquement relation 'groupe')
        $livrables = Livrable::with('groupe')
            ->whereIn('groupe_id', $groupesIds)
            ->latest()
            ->get();

        return view('Encadrant.livrables', compact('livrables'));
    }

    /**
     * Téléchargement du fichier
     */
    public function download($id)
    {
        $livrable = Livrable::findOrFail($id);

        if (Storage::disk('public')->exists($livrable->fichier_path)) {
            return Storage::disk('public')->download($livrable->fichier_path);
        }

        return redirect()->back()->with('error', 'Fichier introuvable sur le serveur.');
    }
    /**
 * DÉtails d'un livrable pour l'encadrant
 */
public function showEncadrant($id)
{
    $livrable = Livrable::with('groupe')->findOrFail($id);

    return view('Encadrant.show_livrable', compact('livrable'));
}
/**
 * Mettre à jour le statut d'un livrable
 */
public function updateStatut(Request $request, $id)
{
    $request->validate([
        'statut' => 'required|in:Valide,Rejete,déposé',
    ]);

    $livrable = Livrable::findOrFail($id);
    $livrable->update([
        'statut' => $request->statut,
    ]);

    return redirect()->back()->with('success', 'Le statut du livrable a été mis à jour.');
}
}
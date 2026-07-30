<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EncadrantController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\LivrableController;
use App\Http\Controllers\MessagerieController;

// ==========================================
// ACCUEIL (Choix des profils)
// ==========================================
Route::get('/', function () {
    return view('auth.register_choice');
})->name('home');

// ==========================================
// ROUTES PUBLIQUES (Login & Inscription)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register_choice', [AuthController::class, 'showRegisterChoice'])->name('register.choice');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ROUTES PROTÉGÉES (Connexion requise)
// ==========================================
Route::middleware(['auth'])->group(function () {

    // --- ROUTES ÉTUDIANT ---
    Route::prefix('etudiant')->name('etudiant.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/sujets', [StudentController::class, 'sujets'])->name('sujets');
        Route::post('/sujets/choisir/{id}', [StudentController::class, 'choisirSujet'])->name('sujets.choisir');
        
        // Gestion du groupe
        Route::get('/groupe', [StudentController::class, 'groupe'])->name('groupe');
        Route::get('/groupe/creer', [StudentController::class, 'createGroupe'])->name('groupe.create');
        Route::post('/groupe/store', [StudentController::class, 'storeGroupe'])->name('groupe.store');

        Route::get('/calendrier', [StudentController::class, 'calendrier'])->name('calendrier');
        Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');

        // Livrables Étudiant
        Route::get('/livrables', [LivrableController::class, 'indexEtudiant'])->name('livrables');
        Route::post('/livrables', [LivrableController::class, 'store'])->name('livrables.store');

        // Messagerie Étudiant
        Route::get('/messagerie', [MessagerieController::class, 'index'])->name('messagerie');
    });

    // --- ROUTES ENSEIGNANT / ENCADRANT ---
    Route::prefix('Encadrant')->name('Encadrant.')->group(function () {
        Route::get('/dashboard', [EncadrantController::class, 'dashboard'])->name('dashboard');
        Route::get('/sujets', [EncadrantController::class, 'sujets'])->name('sujets');
        Route::post('/sujets', [EncadrantController::class, 'storeSujet'])->name('sujets.store');
        Route::get('/groupes', [EncadrantController::class, 'groupes'])->name('groupes');
        
        // Livrables Encadrant
        Route::get('/livrables', [LivrableController::class, 'indexEncadrant'])->name('livrables');
        Route::get('/livrables/{id}', [LivrableController::class, 'showEncadrant'])->name('livrables.show');
        Route::post('/livrables/{id}/evaluer', [LivrableController::class, 'evaluer'])->name('livrables.evaluer');

        // Messagerie Encadrant
        Route::get('/messagerie', [MessagerieController::class, 'index'])->name('messagerie');

        Route::get('/calendrier', [EncadrantController::class, 'calendrier'])->name('calendrier');
        Route::get('/notifications', [EncadrantController::class, 'notifications'])->name('notifications');
    });

    // --- ROUTES CHEF DE DÉPARTEMENT ---
    Route::prefix('chef-departement')->name('chef departement.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [ChefController::class, 'dashboard'])->name('dashboard');

        // Sujets
        Route::get('/sujets', [ChefController::class, 'sujets'])->name('sujets');
        Route::get('/sujets/index', [ChefController::class, 'sujets'])->name('sujets.index');
        Route::patch('/sujets/{sujet}/valider', [ChefController::class, 'validerSujet'])->name('sujets.valider');
        Route::patch('/sujets/{sujet}/refuser', [ChefController::class, 'refuserSujet'])->name('sujets.refuser');

        // Enseignants
        Route::get('/enseignants', [ChefController::class, 'enseignantsIndex'])->name('enseignants');
        Route::get('/enseignants/index', [ChefController::class, 'enseignantsIndex'])->name('enseignants.index');
        Route::get('/enseignants/creer', [ChefController::class, 'enseignantsCreate'])->name('enseignants.create');
        Route::post('/enseignants', [ChefController::class, 'enseignantsStore'])->name('enseignants.store');

        // Groupes
        Route::get('/groupes', [ChefController::class, 'groupesIndex'])->name('groupes.index');
        Route::post('/groupes/{groupe}/attribuer', [ChefController::class, 'attribuerEncadrant'])->name('groupes.attribuer');

        // Calendrier & Événements
        Route::get('/calendrier', [ChefController::class, 'calendrierIndex'])->name('calendrier.index');
        Route::get('/events', [ChefController::class, 'getEvents'])->name('events.get');
        Route::post('/events', [ChefController::class, 'storeEvent'])->name('events.store');

        // Notifications
        Route::get('/notifications', [ChefController::class, 'notificationsIndex'])->name('notifications.index');
        Route::post('/notifications', [ChefController::class, 'storeNotification'])->name('notifications.store');

       
    });

    // --- ACTIONS COMMUNES ---
    // Téléchargement des livrables
    Route::get('/livrables/{id}/download', [LivrableController::class, 'download'])->name('livrables.download');

    // Envoi de messages
    Route::post('/messagerie/send', [MessagerieController::class, 'store'])->name('messagerie.send');

});
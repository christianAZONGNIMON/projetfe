<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegisterChoice()
    {
        return view('auth.register_choice');
    }

    public function showRegisterForm(Request $request)
    {
        $role = $request->query('role', 'etudiant');
        return view('auth.register', compact('role'));
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Nettoyage de l'email
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirections selon le rôle
            if ($user->role === 'etudiant') {
                return redirect()->route('etudiant.dashboard');
            } elseif ($user->role === 'encadrant') {
                return redirect()->route('Encadrant.dashboard');
            } elseif ($user->role === 'chef') {
                return redirect()->route('chef departement.dashboard');
            }

            return redirect()->intended('/');
        }

        throw ValidationException::withMessages([
            'email' => 'Identifiants incorrects.',
        ]);
    }

    public function register(Request $request)
    {
        // 1. Validation de base
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'     => 'Le champ nom et prénom est obligatoire.',
            'email.unique'      => 'Cet email est déjà inscrit.',
            'password.min'      => 'Le mot de passe doit faire au moins 8 caractères.',
            'password.confirmed'=> 'Les mots de passe ne correspondent pas.',
        ]);

        $email = strtolower(trim($request->email));

        // 2. Vérification du domaine institutionnel ENEAM
        if (!str_contains($email, 'eneam.bj')) {
            return back()->withInput()->withErrors([
                'email' => 'Vous devez utiliser une adresse email officielle ENEAM (contenant eneam.bj).'
            ]);
        }

        // 3. Création du compte (Rôle bloqué sur étudiant)
        User::create([
            'name'     => $request->name,
            'email'    => $email,
            'password' => Hash::make($request->password),
            'role'     => 'etudiant',
        ]);

        // 4. Redirection vers la page de connexion
        return redirect()->route('login')->with('success', 'Votre compte a été créé avec succès ! Veuillez vous connecter.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
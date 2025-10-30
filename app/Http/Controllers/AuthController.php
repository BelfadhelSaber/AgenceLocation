<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User; // Assurez-vous d'importer le modèle User

class AuthController extends Controller
{
    // --- CONNEXION ---
    // Les méthodes showLoginForm et login sont incluses ici pour la cohérence

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/Acceuil');
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ])->redirectTo(route('login'));
    }

    // --- INSCRIPTION ---

    /**
     * Affiche le formulaire d'inscription.
     */
    public function showRegistrationForm()
    {
        return view('login');
    }

    /**
     * Gère l'inscription du nouvel utilisateur.
     */
    public function register(Request $request)
    {
        // 1. Validation des données (Nom, Email unique, Mot de passe min 8 et confirmation)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            // Messages de validation en français
            'name.required' => 'Le nom complet est obligatoire.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé par un autre compte.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        // 2. Création de l'utilisateur et hachage du mot de passe
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hachage crucial
        ]);

        // 3. Connexion automatique de l'utilisateur
        Auth::login($user);

        $request->session()->regenerate();

        // Redirection vers le tableau de bord
        return redirect()->intended('/Acceuil');
    }

    // --- DÉCONNEXION ---

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

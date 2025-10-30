<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/Acceuil', function () {
    return view('acceuil');
});
Route::get('/Voiture', function () {
    return view('voiture');
});

Route::get('/Contact', function () {
    return view('contact');
});

Route::get('/signup', function () {
    return view('signup');
});

// Routes d'authentification (Connexion et Inscription)
Route::controller(AuthController::class)->group(function () {

    // --- CONNEXION ---
    // Affiche le formulaire de connexion (GET /login)
    Route::get('/login', 'showLoginForm')->name('login');
    // Traite la soumission du formulaire (POST /login)
    Route::post('/login', 'login')->name('login.post');

    // --- INSCRIPTION ---
    // Affiche le formulaire d'inscription (GET /register)
    Route::get('/signup', 'showRegistrationForm')->name('register');
    // Traite la soumission du formulaire d'inscription (POST /register)
    Route::post('/signup', 'register')->name('signup.post');

    // --- DÉCONNEXION ---
    Route::post('/logout', 'logout')->name('logout.post')->middleware('auth');
});


/*// Route après connexion (protégée par le middleware 'auth')
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return "Bienvenue sur votre tableau de bord ! Vous êtes connecté.";
    })->name('dashboard');
});*/

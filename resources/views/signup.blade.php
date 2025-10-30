<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Drive Facile | Location de Voitures Premium</title>
    <!-- Chargement de Tailwind CSS via CDN pour l'exemple -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Configuration de la police Inter par défaut */
        body { font-family: 'Inter', sans-serif; }
        /* Style pour centrer la carte d'inscription sur l'écran */
        .register-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body class="register-bg">

    <!-- Carte d'Inscription (Centrée et Responsive) -->
    <div class="w-full max-w-lg mx-auto p-4 sm:p-8">
        <div class="bg-white rounded-xl shadow-2xl p-6 sm:p-10">

            <div class="text-center mb-8">
                <!-- Logo et Nom de l'Entreprise -->
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <svg class="h-10 w-10 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v2m0 0v2m0-2h2m-2 0h-2m-1 7l-5.464-5.464a8 8 0 1111.314-11.314L20 4v2h2v2h2l-2 2z" />
                    </svg>
                    <h1 class="text-3xl font-extrabold text-gray-900">Drive Facile</h1>
                </div>
                <h2 class="text-xl font-semibold text-gray-700">Créer votre compte</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Déjà un compte ? <a href="/login" class="font-medium text-indigo-600 hover:text-indigo-500">Connectez-vous ici</a>
                </p>
            </div>

            <!-- Formulaire d'Inscription -->
            <form method="POST" action='/signup' class="space-y-6">
                @csrf

                <!-- Champ Nom Complet -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom Complet</label>
                    <input id="name" name="name" type="text" autocomplete="name" required
                           class="appearance-none block w-full px-3 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="Votre Nom Prénom" value="{{ old('name') }}">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Adresse Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="appearance-none block w-full px-3 py-2 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="votre.email@exemple.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Mot de Passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de Passe</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="appearance-none block w-full px-3 py-2 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="Minimum 8 caractères">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Confirmation Mot de Passe -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer Mot de Passe</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="Répéter le mot de passe">
                </div>

                <!-- Bouton d'Inscription Principal -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Créer un Compte
                    </button>
                </div>
            </form>

            <!-- Lien de retour à l'accueil -->
            <div class="mt-8 text-center">
                <a href="/Acceuil" class="text-sm font-medium text-gray-500 hover:text-indigo-600">
                    &larr; Retour à la page d'accueil
                </a>
            </div>
        </div>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Drive Facile | Location de Voitures Premium</title>
    <!-- Chargement de Tailwind CSS via CDN pour l'exemple -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Configuration de la police Inter par défaut */
        body { font-family: 'Inter', sans-serif; }
        /* Style pour centrer la carte de connexion sur l'écran */
        .login-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f3f4f6; /* gray-100 */
        }
    </style>
</head>
<body class="login-bg">

    <!-- Carte de Connexion (Centrée et Responsive) -->
    <div class="w-full max-w-md mx-auto p-4 sm:p-8">
        <div class="bg-white rounded-xl shadow-2xl p-6 sm:p-10">

            <div class="text-center mb-8">
                <!-- Logo et Nom de l'Entreprise (Drive Facile) -->
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <svg class="h-10 w-10 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.727A8 8 0 016.343 15.273L4.405 17.15A1 1 0 005.112 18.847l2.67-1.335A9.954 9.954 0 0012 18c2.186 0 4.24-.658 5.86-1.787l2.67 1.335a1 1 0 00.707-.007 1 1 0 00.301-1.077l-1.93-1.87zM12 12a2 2 0 100-4 2 2 0 000 4z" />
                    </svg>
                    <h1 class="text-3xl font-extrabold text-gray-900">Drive Facile</h1>
                </div>
                <h2 class="text-xl font-semibold text-gray-700">Connectez-vous à votre compte</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Ou <a href="/signup" class="font-medium text-indigo-600 hover:text-indigo-500">créez un nouveau compte</a>
                </p>
            </div>

            <!-- Affichage des messages d'erreur de session (ex: identifiants incorrects) -->
            @if(session('status'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4" role="alert">
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            <!-- Formulaire de Connexion -->
            <!-- Utilisation de la directive @csrf et de la fonction route() de Laravel -->
            <form method="POST" action="/login" class="space-y-6">
                @csrf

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
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                           class="appearance-none block w-full px-3 py-2 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                           placeholder="********">

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Options (Se souvenir de moi / Mot de passe oublié) -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            Se souvenir de moi
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">
                            Mot de passe oublié ?
                        </a>
                    </div>
                </div>

                <!-- Bouton de Connexion Principal -->
                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-lg font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150">
                        Se Connecter
                    </button>
                </div>
            </form>

            <!-- Séparateur et options sociales (omises pour la logique Laravel, mais conservées pour le design) -->
            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">
                            Ou continuez avec
                        </span>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="#" class="w-full flex items-center justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                        <!-- Icône Google (SVG) -->
                        <svg class="w-5 h-5 mr-3" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M44.5 20H48V24H44.5C44.5 21.3431 43.6569 18.7909 42.0673 16.6575L39.8143 18.3377C40.9419 19.8275 41.5 21.8213 41.5 24C41.5 27.5678 39.8988 30.704 37.5 32.793V32.793L37.793 35.539C40.9419 33.1555 43 28.8415 43 24C43 22.9556 42.8465 21.9366 42.5599 21.0667H44.5Z" fill="#4285F4"/><path d="M24 48C30.6385 48 36.6358 45.4735 40.854 41.2299L37.5684 38.0169C34.7876 40.7844 29.6974 43 24 43C16.9298 43 11.2335 38.647 8.9135 32.793H12.2777V36.0069C13.5113 38.8687 15.548 41.2858 18.1523 43.0844C20.7566 44.883 24.1147 45.9997 27.7027 46.0003H27.7037C26.4716 46.9427 25.1432 47.671 23.7388 48H24Z" fill="#34A853"/><path d="M8.91349 32.793L5.5 30.636V36.0069C5.5 39.7303 6.94825 43.1492 9.5375 45.4608L12.2777 43.0844C10.7588 41.383 9.77125 39.3787 9.59375 37.2882L8.91349 32.793Z" fill="#FBBC05"/><path d="M24 5C19.7825 5 15.8238 6.54975 12.606 9.28875L9.5375 6.46075C12.5925 3.3275 18.0675 1 24 1C27.0975 1 30.075 1.7375 32.7225 3.1235L35.7913 0.2875C32.4862 -0.8715 28.375 0 24 0H24V5Z" fill="#EA4335"/></svg>
                        Google
                    </a>
                    <a href="#" class="w-full flex items-center justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition duration-150">
                        <!-- Icône Apple (SVG) -->
                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm4.316 19.344c.007-.15.007-.29.007-.44.02-.387-.14-.738-.344-1.04-.26-.395-.595-.73-.997-.99-.548-.35-1.144-.54-1.782-.54-1.127 0-2.14.733-2.618 1.94-.09.22-.16.45-.224.68-.074.25-.138.51-.194.76-.08.35-.136.71-.136 1.08 0 .8.17 1.57.47 2.29.07-.06.13-.13.19-.19.64-.67.97-1.52 1.01-2.45.02-.45-.04-.9-.12-1.35-.09-.54-.23-1.07-.4-1.58-.29-.87-.7-1.68-1.22-2.39-1.03-1.42-2.8-2.36-4.63-2.36-1.58 0-3.08.57-4.22 1.6-1.56 1.4-2.28 3.51-1.92 5.56.23 1.34 1.13 2.5 2.55 3.1.28.12.56.24.84.35.7.27 1.41.45 2.13.52.02.13.04.26.06.39.29 1.62.9 3.09 1.8 4.43.14.2.29.39.44.57.38.45.83.84 1.31 1.15.54.34 1.12.51 1.72.51 1.07 0 2.06-.69 2.53-1.73.07-.16.14-.32.19-.48.06-.17.11-.35.15-.53.04-.21.06-.43.06-.65 0-.66-.17-1.3-.47-1.9zm-3.83-8.83c.75-.85 1.1-1.93 1.01-3.04-.03-.38-.07-.75-.14-1.13-.13-.7-.41-1.38-.83-1.99-.81-1.18-2.1-2.07-3.48-2.38-1.51-.35-3.04.09-4.25 1.19-.34.3-.64.63-.92.99-.44.55-.77 1.15-.99 1.79-.3 1.1-.1 2.25.6 3.23.4.58.9 1.07 1.46 1.47 1.1.78 2.37 1.13 3.65 1.05 1.12-.07 2.17-.43 3.05-1.08z"/>
                        </svg>
                        Apple
                    </a>
                </div>
            </div>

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

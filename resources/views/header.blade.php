<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACCEUIL - Drive Facile | Location de Voitures Premium</title>
    <!-- Chargement de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Configuration de la police Inter par défaut */
        body { font-family: 'Inter', sans-serif; }
        .hero-bg {
            /* Utilisation d'une image de remplacement stylisée */
            background: linear-gradient(rgba(10, 25, 41, 0.7), rgba(10, 25, 41, 0.9)),
                        url('https://placehold.co/1920x1080/1f2937/ffffff?text=Voiture+Premium');
            background-size: cover;
            background-position: center;
        }
        .cta-button {
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- En-tête (Header) et Navigation -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="#" class="flex items-center space-x-2">
                    <svg class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.727A8 8 0 016.343 15.273L4.405 17.15A1 1 0 005.112 18.847l2.67-1.335A9.954 9.954 0 0012 18c2.186 0 4.24-.658 5.86-1.787l2.67 1.335a1 1 0 00.707-.007 1 1 0 00.301-1.077l-1.93-1.87zM12 12a2 2 0 100-4 2 2 0 000 4z" />
                    </svg>
                    <span class="text-xl font-extrabold text-gray-900">Drive Facile</span>
                </a>
                <!-- Liens de Navigation -->
                <nav class="hidden md:flex space-x-8">
                    <a href="/Acceuil" class="text-gray-500 hover:text-indigo-600 transition duration-150 font-medium">Accueil</a>
                    <a href="/Voiture" class="text-gray-500 hover:text-indigo-600 transition duration-150 font-medium">Nos Véhicules</a>
                    <a href="/Contact" class="text-gray-500 hover:text-indigo-600 transition duration-150 font-medium">Contact</a>
                </nav>
                <!-- Bouton de connexion -->
                <div class="hidden md:block">
                    <a href="/login">
                    <button  class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition duration-150 shadow-md">
                        Se Connecter
                    </button></a>
                </div>

                <div class="hidden md:block">
                    @csrf
                    <a href="/Acceuil">
                    <button  class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition duration-150 shadow-md">
                        se Déconnecter
                    </button></a>
                </div>
                <!-- Menu Mobile (simplifié) -->
                <button class="md:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            </div>
        </div>
    </header>
    @yield('content')

    </body>
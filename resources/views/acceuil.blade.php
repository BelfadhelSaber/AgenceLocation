
    @extends('header')
    @section('content')


    <main>
        <!-- Section Héro (Grande image de fond + Barre de Recherche) -->
        <section class="hero-bg py-20 sm:py-32 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight mb-4">
                    Louez la voiture de vos rêves. <br class="hidden sm:inline"> Sans stress.
                </h1>
                <p class="text-xl sm:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto">
                    Découvrez une flotte premium, des tarifs transparents et une réservation en ligne ultra-rapide.
                </p>
                <a href="#search" class="inline-block cta-button bg-indigo-600 text-white text-lg font-semibold px-8 py-3 rounded-xl hover:bg-indigo-700 transition duration-300">
                    Explorer la Flotte
                </a>
            </div>
        </section>

        <!-- Barre de Recherche Intégrée (simulée) -->
        <div id="search" class="bg-white py-6 shadow-2xl rounded-xl -mt-16 relative z-30 max-w-6xl mx-auto p-4 sm:p-8">
            <form class="grid grid-cols-1 gap-4 md:grid-cols-4 md:gap-6 items-end">
                <!-- Lieu de Prise en Charge -->
                <div>
                    <label for="location" class="block text-sm font-semibold text-gray-700 mb-1">Lieu de Prise en Charge</label>
                    <input type="text" id="location" placeholder="Ex: Paris, Aéroport CDG" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <!-- Date de Début -->
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-1">Date de Départ</label>
                    <input type="date" id="start_date" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <!-- Date de Fin -->
                <div>
                    <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-1">Date de Retour</label>
                    <input type="date" id="end_date" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <!-- Bouton de Recherche -->
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-200 shadow-md">
                    Rechercher (150+ Voitures)
                </button>
            </form>
        </div>


        <!-- Section Avantages Clés -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <h2 class="text-3xl font-bold text-center mb-12">Pourquoi choisir Drive Facile ?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Avantage 1 -->
                <div class="flex flex-col items-center text-center p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-indigo-100 p-4 rounded-full mb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2-.9 2-2s-.89-2-2-2-2 .9-2 2 .89 2 2 2zM21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Prix Transparents</h3>
                    <p class="text-gray-600">Pas de frais cachés. Le prix que vous voyez est le prix que vous payez. Simplicité garantie.</p>
                </div>

                <!-- Avantage 2 -->
                <div class="flex flex-col items-center text-center p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-indigo-100 p-4 rounded-full mb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Réservation Instantanée</h3>
                    <p class="text-gray-600">Confirmez votre véhicule en moins de 3 minutes. Notre système est rapide et sécurisé.</p>
                </div>

                <!-- Avantage 3 -->
                <div class="flex flex-col items-center text-center p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <div class="bg-indigo-100 p-4 rounded-full mb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5 5.754 5 4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Flotte Récente</h3>
                    <p class="text-gray-600">Profitez de véhicules neufs ou très récents, parfaitement entretenus pour votre sécurité.</p>
                </div>
            </div>
        </section>

        <!-- Section Call to Action secondaire -->
        <section class="bg-indigo-600 py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <h2 class="text-3xl font-bold mb-4">Prêt à prendre la route ?</h2>
                <p class="text-lg opacity-90 mb-8">
                    Découvrez nos offres spéciales du mois et commencez votre voyage en toute sérénité.
                </p>
                <a href="#" class="inline-block bg-white text-indigo-600 font-bold px-8 py-3 rounded-xl hover:bg-gray-100 transition duration-300 shadow-lg">
                    Voir les Offres
                </a>
            </div>
        </section>

    </main>

    <!-- Pied de Page (Footer) -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Colonne 1: Infos -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-indigo-400">Drive Facile</h4>
                    <p class="text-sm text-gray-400">Location de voitures haut de gamme pour tous vos besoins, 24/7.</p>
                </div>
                <!-- Colonne 2: Liens Rapides -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens Rapides</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Mon Compte</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-150">Conditions Générales</a></li>
                    </ul>
                </div>
                <!-- Colonne 3: Contact -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <p class="text-sm text-gray-400">Email: contact@drivefacile.fr</p>
                    <p class="text-sm text-gray-400">Téléphone: +33 1 23 45 67 89</p>
                </div>
                <!-- Colonne 4: Réseaux Sociaux -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Suivez-nous</h4>
                    <div class="flex space-x-4">
                        <!-- Icônes simplifiées (SVG) -->
                        <a href="#" class="text-gray-400 hover:text-indigo-400 transition duration-150">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-3 7h-2c-.407 0-.695.16-.695.738v1.362h3l-.367 3h-2.633v7h-3v-7h-2v-3h2v-2.19c0-1.785.918-2.81 3.257-2.81h2.743v3z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-indigo-400 transition duration-150">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.791-1.574 2.162-2.722-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.582 0-6.495 2.915-6.495 6.494 0 .509.057 1.002.169 1.474-5.412-.27-10.211-2.872-13.42-6.819-.567.971-.89 2.096-.89 3.305 0 2.254 1.14 4.249 2.869 5.412-1.06-.034-2.05-.328-2.914-.803.001.022.001.043.001.065 0 3.149 2.23 5.768 5.197 6.362-.542.148-1.115.226-1.702.226-.417 0-.822-.041-1.222-.116.824 2.578 3.2 4.453 6.012 4.495-2.217 1.741-4.997 2.784-8.033 2.784-.52 0-1.03-.031-1.536-.091 2.868 1.849 6.29 2.932 9.986 2.932 11.986 0 18.513-9.912 18.513-18.513 0-.281-.005-.562-.014-.842.983-.717 1.83-1.611 2.502-2.628z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-gray-700 text-center">
                <p class="text-sm text-gray-500">&copy; 2024 Drive Facile. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    @endsection
</body>
</html>


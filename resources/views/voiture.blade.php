

    @extends('header')
    @section('content')

    <main class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 text-center mb-4">
                Découvrez Notre Flotte
            </h1>
            <p class="text-xl text-gray-600 text-center mb-16 max-w-2xl mx-auto">
                Des citadines économiques aux berlines de luxe, trouvez le véhicule parfait pour votre prochaine aventure.
            </p>

            <!-- Filtres/Barre de Recherche (Simplifiée) -->
            <div class="bg-white p-6 rounded-xl shadow-lg mb-12">
                <form class="grid grid-cols-2 gap-4 md:grid-cols-5 md:gap-6 items-end">
                    <!-- Catégorie -->
                    <div class="col-span-1">
                        <label for="category" class="block text-sm font-medium text-gray-700">Catégorie</label>
                        <select id="category" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                            <option>Toutes</option>
                            <option>Citadine</option>
                            <option>Berline</option>
                            <option>SUV</option>
                            <option>Luxe</option>
                        </select>
                    </div>
                    <!-- Prix Max -->
                    <div class="col-span-1">
                        <label for="max_price" class="block text-sm font-medium text-gray-700">Prix Max. (€/jour)</label>
                        <input type="number" id="max_price" placeholder="Ex: 80" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <!-- Boite de Vitesse -->
                    <div class="col-span-1">
                        <label for="transmission" class="block text-sm font-medium text-gray-700">Transmission</label>
                        <select id="transmission" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                            <option>Auto & Manuelle</option>
                            <option>Automatique</option>
                            <option>Manuelle</option>
                        </select>
                    </div>
                    <!-- Capacité -->
                    <div class="col-span-1">
                        <label for="capacity" class="block text-sm font-medium text-gray-700">Places</label>
                        <input type="number" id="capacity" placeholder="Ex: 5" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <!-- Bouton de Filtrage -->
                    <button type="submit" class="col-span-2 md:col-span-1 w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-200 shadow-md">
                        Filtrer
                    </button>
                </form>
            </div>

            <!-- Grille des Véhicules -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Carte Véhicule 1 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/3b82f6/ffffff?text=Peugeot+308" onerror="this.onerror=null;this.src='https://placehold.co/600x400/3b82f6/ffffff?text=Peugeot+308'" alt="Peugeot 308" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Peugeot 308 (2023)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">Citadine compacte | Automatique | 5 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">55€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>

                <!-- Carte Véhicule 2 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/10b981/ffffff?text=Mercedes+Classe+C" onerror="this.onerror=null;this.src='https://placehold.co/600x400/10b981/ffffff?text=Mercedes+Classe+C'" alt="Mercedes Classe C" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Mercedes Classe C (2024)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">Berline de Luxe | Automatique | 5 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">120€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>

                <!-- Carte Véhicule 3 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/ef4444/ffffff?text=Renault+Clio" onerror="this.onerror=null;this.src='https://placehold.co/600x400/ef4444/ffffff?text=Renault+Clio'" alt="Renault Clio" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Renault Clio (2022)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">Citadine Économique | Manuelle | 5 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">35€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>

                <!-- Carte Véhicule 4 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/f59e0b/ffffff?text=SUV+Familial" onerror="this.onerror=null;this.src='https://placehold.co/600x400/f59e0b/ffffff?text=SUV+Familial'" alt="SUV Familial" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Peugeot 5008 (2021)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">SUV Familial | Automatique | 7 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">80€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>

                <!-- Carte Véhicule 5 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/8b5cf6/ffffff?text=BMW+Série+3" onerror="this.onerror=null;this.src='https://placehold.co/600x400/8b5cf6/ffffff?text=BMW+Série+3'" alt="BMW Série 3" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">BMW Série 3 (2023)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">Berline Sportive | Automatique | 5 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">110€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>

                <!-- Carte Véhicule 6 : TITRE, IMAGE, DESCRIPTION, PRIX, BOUTON -->
                <div class="car-card bg-white rounded-xl overflow-hidden shadow-lg">
                    <img src="https://placehold.co/600x400/06b6d4/ffffff?text=Fiat+500" onerror="this.onerror=null;this.src='https://placehold.co/600x400/06b6d4/ffffff?text=Fiat+500'" alt="Fiat 500" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Fiat 500 (2022)</h3> <!-- TITRE -->
                        <p class="text-sm text-gray-500 mb-4">Mini Citadine | Manuelle | 4 places</p> <!-- DESCRIPTION -->

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-3xl font-extrabold text-indigo-600">30€</span> <!-- PRIX -->
                            <span class="text-gray-500 font-medium">/ jour</span>
                        </div>

                        <button class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg hover:bg-indigo-700 transition duration-300 shadow-md">
                            Réserver Maintenant
                        </button> <!-- BOUTON RÉSERVER -->
                    </div>
                </div>
            </div>
            <!-- Fin Grille des Véhicules -->

            <!-- Paginaton (Simulation) -->
            <div class="flex justify-center mt-16 space-x-2">
                <button class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg shadow-md">1</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">2</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">3</button>
                <button class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">Suivant &rarr;</button>
            </div>


        </div>
    </main>

    <!-- Pied de Page (Footer) -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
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

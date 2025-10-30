
@extends('header')
@section('content')


<main class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 text-center mb-4">
                Nous Contacter
            </h1>
            <p class="text-xl text-gray-600 text-center mb-16 max-w-2xl mx-auto">
                Que ce soit pour une réservation, une question sur un véhicule ou une assistance, notre équipe est là pour vous.
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Colonne de Gauche : Formulaire de Contact -->
                <div class="bg-white p-8 sm:p-10 rounded-xl shadow-2xl">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Envoyez-nous un Message</h2>
                    <form action="#" method="POST" class="space-y-6">
                        <!-- Nom Complet -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom Complet</label>
                            <input type="text" id="name" name="name" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Votre nom et prénom">
                        </div>
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Adresse Email</label>
                            <input type="email" id="email" name="email" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500" placeholder="exemple@drivefacile.fr">
                        </div>
                        <!-- Sujet -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                            <select id="subject" name="subject" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                                <option disabled selected>Sélectionnez un sujet</option>
                                <option>Demande de réservation</option>
                                <option>Question sur les tarifs</option>
                                <option>Assistance technique</option>
                                <option>Autre</option>
                            </select>
                        </div>
                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Votre Message</label>
                            <textarea id="message" name="message" rows="4" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Détaillez votre demande ici..."></textarea>
                        </div>
                        <!-- Bouton d'envoi -->
                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 shadow-md">
                            Envoyer le Message
                        </button>
                    </form>
                </div>

                <!-- Colonne de Droite : Infos et Localisation -->
                <div class="space-y-12">
                    <!-- Informations de Contact Directes -->
                    <div class="bg-white p-8 rounded-xl shadow-xl">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Informations Directes</h2>

                        <div class="space-y-6">
                            <!-- Téléphone -->
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-indigo-100 rounded-full">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.128a11.042 11.042 0 005.516 5.516l1.128-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Service Client (24/7)</p>
                                    <p class="text-lg font-semibold text-gray-900">+216 23897703</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-indigo-100 rounded-full">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-17 4v7a2 2 0 002 2h12a2 2 0 002-2v-7" /></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Questions Générales</p>
                                    <p class="text-lg font-semibold text-gray-900">drivefacile@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Localisation (Placeholder pour la carte) -->
                    <div class="bg-white p-8 rounded-xl shadow-xl">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Notre Siège Principal</h2>
                        <div class="aspect-w-16 aspect-h-9 w-full rounded-lg overflow-hidden border border-gray-200">
                            <!-- Placeholder de Carte -->
                            <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-center text-gray-500 font-medium rounded-lg">
                                [Image d'une carte de la France]
                                <p>Emplacement du Siège Social à Midoun (Carte Simulée)</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700 mt-4">
                             Rue de la liberté, Midoun 4116, Djerba
                        </p>
                    </div>
                </div>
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
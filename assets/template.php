<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three In One Ministries - Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        churchOrange: '#FF8C00',
                        churchDark: '#1a1a1a',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-2">
                    <img src="../simple_church_website/logo.png" alt="Logo" class="h-12 w-auto">
                    <span class="font-bold text-xl tracking-tight hidden md:block">THREE IN ONE <span class="text-churchOrange">MINISTRIES</span></span>
                </div>
                <div class="hidden md:flex space-x-8 font-medium">
                    <a href="#accueil" class="hover:text-churchOrange transition">Accueil</a>
                    <a href="#mission" class="hover:text-churchOrange transition">Mission</a>
                    <a href="#annonces" class="hover:text-churchOrange transition">Annonces</a>
                    <a href="#horaires" class="hover:text-churchOrange transition">Horaires</a>
                    <a href="#contact" class="hover:text-churchOrange transition">Contact</a>
                </div>
                <div>
                    <a href="#donation" class="bg-churchOrange text-white px-6 py-2 rounded-full font-bold hover:bg-orange-600 transition shadow-lg">FAIRE UN DON</a>
                </div>
            </div>
        </div>
    </nav>

    <section id="accueil" class="relative h-screen flex items-center justify-center text-center text-white pt-20">
        <div class="absolute inset-0 bg-black/60 z-10"></div>
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&q=80')] bg-cover bg-center"></div>
        
        <div class="relative z-20 px-4 max-w-4xl">
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 uppercase">Unir le monde par la <span class="text-churchOrange">Foi</span></h1>
            <p class="text-xl md:text-2xl mb-10 text-gray-200">Rejoignez une communauté vibrante dédiée à l'enseignement biblique et à l'amour du prochain.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="#annonces" class="bg-churchOrange px-8 py-4 rounded-lg font-bold text-lg hover:scale-105 transition">Dernières Publications</a>
                <a href="#horaires" class="bg-white text-churchDark px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition">Nos Cultes</a>
            </div>
        </div>
    </section>


    <!-- contenue de chaque page ici selon le role de la page -->



    <!-- contenue de chaque page ici selon le role de la page -->

    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-bold mb-8">Contactez-nous</h2>
                <form class="space-y-4">
                    <input type="text" placeholder="Nom Complet" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange">
                    <input type="email" placeholder="Email" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange">
                    <textarea placeholder="Votre message" rows="5" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange"></textarea>
                    <button class="bg-churchDark text-white w-full py-4 rounded-lg font-bold hover:bg-black transition">ENVOYER</button>
                </form>
            </div>
            <div class="space-y-8">
                <h2 class="text-4xl font-bold mb-8">Localisation</h2>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange italic"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Siège Social</h4>
                        <p class="text-gray-600">123 Avenue de la Foi, Ville, Pays</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Téléphone</h4>
                        <p class="text-gray-600">+243 000 000 000</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Email</h4>
                        <p class="text-gray-600">contact@threeinone.org</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-churchDark text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-12">
            <div class="col-span-1 md:col-span-2">
                <img src="logo.png" alt="Logo" class="h-16 mb-6 grayscale brightness-200">
                <p class="max-w-sm">Une église dédiée à l'enseignement de la saine doctrine et à l'impact social à travers le monde.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Liens Rapides</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="hover:text-churchOrange transition">Nos Ministères</a></li>
                    <li><a href="#" class="hover:text-churchOrange transition">Témoignages</a></li>
                    <li><a href="#" class="hover:text-churchOrange transition">Vidéos/Sermons</a></li>
                    <li><a href="#" class="hover:text-churchOrange transition">Confidentialité</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6">Suivez-nous</h4>
                <div class="flex gap-4 text-2xl">
                    <a href="#" class="hover:text-churchOrange transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="hover:text-churchOrange transition"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="hover:text-churchOrange transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm">
            &copy; 2023 Three In One Ministries. Tous droits réservés.
        </div>
    </footer>

</body>
</html>
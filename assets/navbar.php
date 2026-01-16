<div id="page-loader" class="fixed inset-0 z-[9999] bg-white flex flex-col items-center justify-center transition-opacity duration-500 opacity-0 pointer-events-none">
    <div class="relative flex items-center justify-center">
        <div class="w-20 h-20 border-4 border-gray-100 border-t-churchOrange rounded-full animate-spin"></div>
        <img src="../simple_church_website/logo.png" alt="Logo" class="absolute h-10 w-auto">
    </div>
    <p class="mt-4 text-churchDark font-black uppercase italic text-xs tracking-[0.3em] animate-pulse">
        Chargement <span class="text-churchOrange">TIOM</span>...
    </p>
</div>

<style>
    /* Empêche le défilement pendant que le loader est visible */
    body.loader-active {
        overflow: hidden;
    }
    #page-loader.visible {
        opacity: 1;
        pointer-events: auto;
    }
</style>

<nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex items-center gap-2">
                <img src="../simple_church_website/logo.png" alt="Logo" class="h-12 w-auto">
                <span class="font-bold text-xl tracking-tight hidden lg:block uppercase italic text-churchDark">
                    THREE IN ONE <span class="text-churchOrange">MINISTRIES</span>
                </span>
            </div>

            <div class="hidden md:flex space-x-8 font-bold text-sm uppercase tracking-widest items-center text-churchDark">
                <a href="index.php" class="hover:text-churchOrange transition">Accueil</a>
                <a href="about.php" class="hover:text-churchOrange transition">Mission</a>
                <a href="annonces.php" class="hover:text-churchOrange transition">news</a>
                <a href="news.php" class="hover:text-churchOrange transition">Annonces</a>
                <a href="contact.php" class="hover:text-churchOrange transition">Contact</a>

                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-churchOrange transition uppercase tracking-widest focus:outline-none">
                        Menu <i class="fas fa-chevron-down text-[10px] group-hover:rotate-180 transition-transform duration-300"></i>
                    </button>
                    <div class="absolute left-0 mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50 overflow-hidden">
                        <div class="py-2">
                            <a href="pastorat.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fas fa-user-tie mr-2 text-xs"></i> Notre Pastorat
                            </a>
                            <a href="cellules.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fas fa-church mr-2 text-xs"></i> Nos Cellules
                            </a>
                            <a href="departements.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fas fa-users mr-2 text-xs"></i> Départements
                            </a>
                            <a href="messagerie.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fa-regular fa-message text-xs"></i> Chat
                            </a>
                            <a href="videos.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fa-solid fa-tv mr-2 text-xs"></i> Videos
                            </a>
                            <a href="events.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fa-solid fa-calendar mr-2 text-xs"></i> Evenements
                            </a>
                            <a href="archives.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fa-solid fa-box-archive mr-2 text-xs"></i> Archives
                            </a>
                            <a href="testimpnials.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fa-solid fa-quote-left mr-2 text-xs"></i> Donner un temoignage
                            </a>
                            <a href="auth.php" class="block px-6 py-3 text-gray-700 hover:bg-orange-50 hover:text-churchOrange transition italic">
                                <i class="fas fa-sign-out-alt mr-2 text-xs"></i> S'athentifier comme membre
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="donation.php" class="hidden sm:block bg-churchOrange text-white px-6 py-3 rounded-full font-black text-xs uppercase tracking-widest hover:bg-churchDark transition shadow-xl active:scale-95">
                    FAIRE UN DON
                </a>
                
                <button id="mobile-menu-button" class="md:hidden text-churchDark text-2xl focus:outline-none p-2 hover:bg-gray-100 rounded-lg transition">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-xl overflow-hidden animate-fade-in-down">
        <div class="px-6 py-8 space-y-6 font-bold text-sm uppercase tracking-widest max-h-[80vh] overflow-y-auto">
            <div class="flex flex-col md:flex-row gap-6 font-bold uppercase text-[11px] tracking-widest">
                <a href="index.php" class="flex items-center gap-2 hover:text-churchOrange transition group">
                    <i class="fas fa-home text-churchOrange/70 group-hover:text-churchOrange"></i> 
                    Accueil
                </a>
                
                <a href="about.php" class="flex items-center gap-2 hover:text-churchOrange transition group">
                    <i class="fas fa-cross text-churchOrange/70 group-hover:text-churchOrange"></i> 
                    Mission
                </a>
                
                <a href="annonces.php" class="flex items-center gap-2 hover:text-churchOrange transition group">
                    <i class="fas fa-newspaper text-churchOrange/70 group-hover:text-churchOrange"></i> 
                    News
                </a>
                
                <a href="news.php" class="flex items-center gap-2 hover:text-churchOrange transition group">
                    <i class="fas fa-bullhorn text-churchOrange/70 group-hover:text-churchOrange"></i> 
                    Annonces
                </a>
                
                <a href="#contact" class="flex items-center gap-2 hover:text-churchOrange transition group">
                    <i class="fas fa-envelope text-churchOrange/70 group-hover:text-churchOrange"></i> 
                    Contact
                </a>
            </div>
            
            <div class="space-y-4">
                <span class="text-gray-400 text-xs tracking-[0.3em]">Autres Menus</span>
                <div class="pl-4 space-y-4 border-l-2 border-churchOrange"> 

                    <a href="pastorat.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fas fa-user-tie mr-2 text-xs"></i> Notre Pastorat
                    </a>
                    <a href="cellules.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fas fa-church mr-2 text-xs"></i> Nos Cellules
                    </a>
                    <a href="departements.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fas fa-users mr-2 text-xs"></i> Départements
                    </a>
                    <a href="messagerie.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fa-regular fa-message text-xs"></i> Chat
                    </a>
                    <a href="videos.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fa-solid fa-tv mr-2 text-xs"></i> Videos
                    </a>
                    <a href="events.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fa-solid fa-calendar mr-2 text-xs"></i> Evenements
                    </a>
                    <a href="archives.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fa-solid fa-box-archive mr-2 text-xs"></i> Archives
                    </a>
                    <a href="testimpnials.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fa-solid fa-quote-left mr-2 text-xs"></i> Donner un temoignage
                    </a>
                    <a href="auth.php" class="block text-gray-600 hover:text-churchOrange italic">
                        <i class="fas fa-sign-out-alt mr-2 text-xs"></i> S'athentifier comme membre
                    </a>
                </div>
            </div>

            <a href="Programme.php" class="block text-churchDark hover:text-churchOrange transition border-b border-gray-50 pb-2">Celendrier Hebdomadaire</a>
            <a href="contact.php" class="block text-churchDark hover:text-churchOrange transition border-b border-gray-50 pb-2">Contactez-Nous</a>
            
            <a href="#donation" class="block w-full text-center bg-churchOrange text-white py-4 rounded-xl shadow-lg">FAIRE UN DON</a>
        </div>
    </div>
</nav>

<script>
    // Script simple pour le menu mobile
    const btn = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    const icon = btn.querySelector('i');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
        // Change l'icône de bars à times (X)
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-times');
        
        // Empêcher le défilement du body lorsque le menu est ouvert
        document.body.style.overflow = menu.classList.contains('hidden') ? 'auto' : 'hidden';
    });

    // Fermer le menu après un clic sur un lien
    const links = menu.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            icon.classList.replace('fa-times', 'fa-bars');
            document.body.style.overflow = 'auto';
        });
    });
    
    // Fermer le menu si l'utilisateur clique à l'extérieur (optionnel)
    document.addEventListener('click', (event) => {
        if (!menu.classList.contains('hidden') && 
            !menu.contains(event.target) && 
            !btn.contains(event.target)) {
            menu.classList.add('hidden');
            icon.classList.replace('fa-times', 'fa-bars');
            document.body.style.overflow = 'auto';
        }
    });
</script>

<style>
    @keyframes fade-in-down {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fade-in-down 0.3s ease-out;
    }
    
    /* Style de la barre de défilement pour le menu mobile */
    #mobile-menu div::-webkit-scrollbar {
        width: 6px;
    }
    
    #mobile-menu div::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    #mobile-menu div::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    #mobile-menu div::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
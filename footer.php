<footer class="bg-churchDark text-gray-400 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-12">
            <div class="col-span-1 md:col-span-2">
                <img src="../simple_church_website/logo.png" alt="Logo" class="h-16 mb-6 grayscale brightness-200">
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
                    <!-- <a href="#" class="hover:text-churchOrange transition"><i class="fab fa-instagram"></i></a> -->
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 mt-12 pt-8 border-t border-gray-800 text-center text-sm">
            &copy; <?php echo date('Y');?> Three In One Ministries. Tous droits réservés.
        </div>
    </footer>

<script>
    const loader = document.getElementById('page-loader');

    // 1. Cacher le loader quand la page est complètement chargée
    window.addEventListener('load', () => {
        loader.classList.remove('visible');
        document.body.classList.remove('loader-active');
    });

    // 2. Afficher le loader quand on clique sur un lien vers une autre page
    document.addEventListener('click', (e) => {
        const link = e.target.closest('a');

        // On vérifie si c'est un lien valide vers une autre page
        if (link && 
            link.href && 
            link.target !== "_blank" && 
            !link.href.includes('#') && // Ne pas déclencher pour les ancres (#mission, #contact)
            !link.href.startsWith('tel:') && 
            !link.href.startsWith('mailto:') &&
            link.hostname === window.location.hostname) {
            
            loader.classList.add('visible');
            document.body.classList.add('loader-active');
        }
    });

    // 3. Gestion du bouton "Précédent" du navigateur (pour cacher le loader au retour)
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            loader.classList.remove('visible');
            document.body.classList.remove('loader-active');
        }
    });
</script>
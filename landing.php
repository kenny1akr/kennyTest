<?php 
require_once './config.php'; 

// Récupération de toutes les données nécessaires (version originale)
$news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC LIMIT 3")->fetchAll();
$pastors = $pdo->query("SELECT * FROM pastors WHERE is_active = 1 LIMIT 3")->fetchAll();
$cells = $pdo->query("SELECT * FROM cells LIMIT 3")->fetchAll();
$testimonies = $pdo->query("SELECT * FROM testimonies WHERE is_approved = 1 LIMIT 3")->fetchAll();
$schedules = $pdo->query("SELECT * FROM schedules ORDER BY FIELD(day_name, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche')")->fetchAll();

// Fonction de secours pour l'affichage des images (évite les erreurs PHP si displayBlob n'est pas définie ailleurs)
if (!function_exists('displayBlob')) {
    function displayBlob($blob) {
        return $blob ? $blob : 'https://via.placeholder.com/400x600?text=Image+Indisponible';
    }
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three In One Ministries - Accueil Dynamique</title>
    <style> 
        /* Compense la hauteur de la navbar fixe pour les ancres (#contact, #mission, etc.) */
        html { scroll-padding-top: 80px; }

        /* Ajustement fluide du titre Hero sur mobile */
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem !important; line-height: 1.1; }
        }
    </style> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php include_once './assets/navbar.php'; ?>

    <section id="accueil" class="relative min-h-screen flex items-center justify-center text-center text-white pt-[80px]">
    <div class="absolute inset-0 bg-black/60 z-10"></div>
    
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&q=80')] bg-cover bg-center"></div>
    
    <div class="relative z-20 px-6 w-full max-w-5xl mx-auto">
    <p class="text-gray-300 text-sm md:text-lg uppercase tracking-[0.3em] mb-10 font-medium italic">
            Three In One Ministries
        </p>

        <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-8xl font-black mb-8 uppercase italic leading-[1.1] tracking-tighter">
            Umwaka w'<br class="block sm:hidden"> <span class="text-churchOrange">Ukwugururirwa Imiryango</span>
        </h1>

        

        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            <a href="#annonces" 
               class="w-full sm:w-auto bg-churchOrange text-white px-8 py-4 rounded-xl font-black uppercase text-sm tracking-widest hover:scale-105 transition-all duration-300 shadow-xl shadow-orange-500/20">
                Dernières Publications
            </a>
            
            <a href="#horaires" 
               class="w-full sm:w-auto bg-white text-churchDark px-8 py-4 rounded-xl font-black uppercase text-sm tracking-widest hover:bg-churchOrange hover:text-white transition-all duration-300 shadow-xl">
                Nos Cultes
            </a>
        </div>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 animate-bounce hidden md:block">
        <i class="fas fa-chevron-down text-churchOrange text-2xl"></i>
    </div>
</section>

    <section id="mission" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left">
                <h2 class="text-churchOrange font-bold tracking-widest uppercase mb-2">Notre Mision</h2>
                <h3 class="text-3xl md:text-4xl font-bold mb-6 text-churchDark italic">La Mission de<br>Three In One Ministries</h3>
                <p class="text-gray-600 text-lg leading-relaxed mb-6 italic">
                    "Luc 4:18-19 : L'Esprit du Seigneur est sur moi, parce qu'il m'a oint pour annoncer une bonne nouvelle aux pauvres. Il m'a envoyé pour proclamer la liberté aux captifs et le recouvrement de la vue aux aveugles, pour libérer les opprimés, pour proclamer l'année de la faveur du Seigneur"    
                </p>
                <ul class="space-y-4 inline-block text-left">
                    <li class="flex items-center gap-3 font-bold uppercase text-xs"><i class="fas fa-check-circle text-churchOrange"></i> Proclamer une Évangile holistique .</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs"><i class="fas fa-check-circle text-churchOrange"></i> Assurer un disciporat des croyants.</li>
                    <li class="flex items-center gap-3 font-bold uppercase text-xs"><i class="fas fa-check-circle text-churchOrange"></i> Faire de la louange et de l'adoration un instrument de transformation.</li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4 text-white">
                <div class="bg-churchOrange h-48 md:h-64 rounded-2xl flex items-center justify-center text-4xl md:text-6xl shadow-xl italic rotate-2">3-IN-1</div>
                <div class="bg-churchDark h-48 md:h-64 rounded-2xl flex flex-col items-center justify-center shadow-xl -rotate-2">
                    <span class="text-4xl font-black text-churchOrange"><?= count($pastors) ?>+</span>
                    <span class="text-[10px] uppercase font-bold tracking-tighter">Pasteurs</span>
                </div>
            </div>
        </div>
    </section>

    <section id="annonces" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-16 gap-6">
                <h3 class="text-4xl md:text-5xl font-black text-churchDark uppercase italic text-center md:text-left">Annonces <span class="text-churchOrange">&</span> News</h3>
                <a href="annonces.php" class="bg-white border-2 border-churchDark px-8 py-4 rounded-full font-black uppercase text-xs hover:bg-churchDark hover:text-white transition">Voir tout</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php if(empty($news)): ?>
                    <p class="col-span-full text-center italic text-gray-400">Aucune annonce récente.</p>
                <?php else: foreach($news as $item): ?>
                <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-xl group border border-gray-100">
                    <div class="relative h-64 overflow-hidden">
                        <?php if(!empty($item['image_blob'])): ?>
                            <img src="<?= htmlspecialchars($item['image_blob']) ?>" class="h-full w-full object-cover group-hover:scale-110 transition duration-500">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center"><i class="fas fa-image text-gray-400 text-4xl"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="p-8">
                        <h4 class="font-black text-xl text-churchDark mb-3 uppercase italic"><?= htmlspecialchars($item['title']) ?></h4>
                        <p class="text-gray-500 text-sm italic mb-6 line-clamp-3 leading-relaxed"><?= htmlspecialchars($item['content']) ?></p>
                        <a href="plus_new.php?id=<?= $item['id'] ?>" class="text-churchOrange font-black text-xs uppercase border-b-2 border-churchOrange pb-1 hover:text-churchDark transition">Lire la suite</a>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <section id="horaires" class="py-20 bg-churchDark text-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-12 uppercase tracking-widest italic">Nos Rendez-vous <span class="text-churchOrange">Hebdomadaires</span></h2>
            <div class="space-y-6">
                <?php foreach($schedules as $s): ?>
                <div class="flex flex-col sm:flex-row justify-between items-center border-b border-gray-700 pb-4 gap-2">
                    <span class="text-lg md:text-xl font-medium italic"><?= htmlspecialchars($s['event_name']) ?> (<?= $s['day_name'] ?>)</span>
                    <span class="text-churchOrange font-bold text-2xl"><?= date('H:i', strtotime($s['start_time'])) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="pastorale" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-4xl md:text-5xl font-black text-churchDark uppercase italic mb-16 text-center">Équipe <span class="text-churchOrange">Pastorale</span></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
                <?php foreach($pastors as $p): ?>
                <div class="group text-center">
                    <div class="relative overflow-hidden rounded-[3rem] shadow-2xl mb-6 aspect-[3/4] mx-auto max-w-[300px]">
                        <img src="<?= displayBlob($p['photo']) ?>" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-churchDark/80 opacity-60"></div>
                    </div>
                    <h4 class="text-2xl font-black uppercase italic text-churchDark"><?= htmlspecialchars($p['name']) ?></h4>
                    <p class="text-churchOrange font-bold text-xs uppercase tracking-widest"><?= htmlspecialchars($p['title']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="cellules" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-4xl md:text-5xl font-black text-churchDark uppercase italic mb-16">Nos Cellules <span class="text-churchOrange">de Prière</span></h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
                <?php foreach($cells as $c): ?>
                <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border-l-8 border-churchOrange hover:scale-105 transition duration-300">
                    <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-churchOrange mb-6 text-2xl">
                        <i class="fas fa-home"></i>
                    </div>
                    <h4 class="text-xl font-black uppercase text-churchDark mb-2"><?= htmlspecialchars($c['name']) ?></h4>
                    <p class="text-gray-500 text-sm italic mb-6"><?= htmlspecialchars($c['address']) ?></p>
                    <span class="text-[10px] font-bold text-churchOrange uppercase tracking-widest"><i class="fas fa-clock mr-2"></i><?= $c['meeting_day'] ?> - <?= $c['meeting_time'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="temoignages" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-4xl md:text-5xl font-black text-churchDark uppercase italic mb-16 text-center">Ils ont trouvé <span class="text-churchOrange">la Paix</span></h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($testimonies as $t): ?>
                <div class="bg-gray-50 p-8 rounded-3xl relative border border-gray-100 shadow-sm">
                    <p class="text-gray-600 italic leading-relaxed mb-8">"<?= htmlspecialchars($t['content']) ?>"</p>
                    <div class="flex items-center gap-4 border-t pt-6">
                        <img src="<?= displayBlob($t['photo_blob']) ?>" class="w-12 h-12 rounded-full object-cover ring-2 ring-churchOrange">
                        <div>
                            <span class="block font-black uppercase text-sm italic"><?= htmlspecialchars($t['author_name']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="relative bg-churchDark rounded-[3rem] md:rounded-[4rem] p-12 md:p-24 overflow-hidden shadow-2xl text-center lg:text-left">
                <div class="absolute top-0 right-0 w-96 h-96 bg-churchOrange/10 rounded-full -mr-48 -mt-48 blur-3xl"></div>
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 items-center gap-12">
                    <div>
                        <h2 class="text-white text-4xl md:text-6xl font-black uppercase italic leading-none mb-6">
                            Ne restez pas <br><span class="text-churchOrange">Visiteur</span>.
                        </h2>
                        <p class="text-gray-400 text-lg italic max-w-md mx-auto lg:mx-0">
                            Devenir membre officiel vous permet de bénéficier d'un suivi pastoral personnalisé et de participer à la mission.
                        </p>
                    </div>
                    <div class="flex flex-col md:flex-row gap-6 justify-center lg:justify-end">
                        <div class="bg-white/5 p-6 rounded-3xl border border-white/10 text-center hidden sm:block">
                            <span class="block text-3xl font-black text-churchOrange mb-1">Registre</span>
                            <span class="text-white text-[10px] uppercase font-bold tracking-widest">Digitalisé</span>
                        </div>
                        <a href="auth.php" class="bg-churchOrange text-white px-12 py-6 rounded-full font-black uppercase tracking-widest text-lg hover:scale-105 transition shadow-xl shadow-orange-500/20 flex items-center justify-center gap-4">
                            S'enregistrer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-black uppercase italic mb-8">Contactez-<span class="text-churchOrange">nous</span></h2>
                <form class="space-y-4">
                    <input type="text" placeholder="Nom Complet" class="w-full p-4 bg-gray-100 rounded-xl focus:outline-churchOrange font-bold italic">
                    <input type="email" placeholder="Email" class="w-full p-4 bg-gray-100 rounded-xl focus:outline-churchOrange font-bold italic">
                    <textarea placeholder="Votre message" rows="5" class="w-full p-4 bg-gray-100 rounded-xl focus:outline-churchOrange font-bold italic"></textarea>
                    <button class="bg-churchDark text-white w-full py-5 rounded-xl font-black uppercase hover:bg-churchOrange transition shadow-lg">Envoyer</button>
                </form>
            </div>
            <div class="space-y-8">
                <h2 class="text-4xl font-black uppercase italic mb-8">Localisation</h2>
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-2xl">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4 class="font-bold text-xl italic uppercase">Siège Social</h4>
                        <p class="text-gray-600 font-medium">Carama, Avenue : Muka N° 80 (ku mayira abiri)</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-2xl">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4 class="font-bold text-xl italic uppercase">Téléphone</h4>
                        <p class="text-gray-600 font-medium">+257 61 79 90 90</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-2xl">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4 class="font-bold text-xl italic uppercase">Email</h4>
                        <p class="text-gray-600 font-medium">umushaha@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>
</body>
</html>
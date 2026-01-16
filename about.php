<?php 
require_once './config.php'; 

// 1. Récupérer les informations de la mission/doctrine
$missionStmt = $pdo->query("SELECT * FROM programs WHERE is_active = 1 LIMIT 3");
$missionPoints = $missionStmt->fetchAll();

// 2. Récupérer les horaires
$schedulesStmt = $pdo->query("SELECT * FROM schedules ORDER BY FIELD(day_name, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche')");
$schedules = $schedulesStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Three In One Ministries</title>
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
<body class="bg-white text-gray-800">

    <?php include './assets/navbar.php'; ?>

    <section class="relative pt-32 pb-16 md:pb-20 bg-churchDark overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-black text-white uppercase italic tracking-tighter mb-4 leading-tight">
                Qui sommes-<span class="text-churchOrange">nous ?</span>
            </h1>
            <p class="text-gray-400 text-sm md:text-xl font-medium max-w-2xl mx-auto uppercase tracking-widest italic">
                La saine doctrine pour la restauration des âmes.
            </p>
        </div>
    </section>

    <section class="py-16 md:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
                <div class="space-y-12">
                    <div class="space-y-4">
                        <h2 class="text-3xl md:text-4xl font-black uppercase italic border-l-8 border-churchOrange pl-6">
                            Notre <span class="text-churchOrange"> Vision</span>
                        </h2>
                        <p class="text-base md:text-lg text-gray-600 leading-relaxed italic">
                            Une eglise et une nation eveillees responsables et integres devant Dieu et les hommes.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-3xl md:text-4xl font-black uppercase italic border-l-8 border-churchOrange pl-6">
                            Notre <span class="text-churchOrange"> Mission</span>
                        </h2>
                        <p class="text-base md:text-lg text-gray-600 leading-relaxed italic">
                            1. Proclamer une Évangile holistique . <br>
                            2. Assurer un disciporat des croyants. <br>
                            3. Faire de la louange et de l'adoration un instrument de transformation. <br>
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-3xl md:text-4xl font-black uppercase italic border-l-8 border-churchOrange pl-6">
                            Notre <span class="text-churchOrange">Base doctrinale</span>
                        </h2>
                        <div class="text-sm md:text-base text-gray-600 leading-relaxed italic space-y-4">
                            <p>1. Que la bible comprenne soixante-six livres, subdivisee en une premiere partie de trente-neuf livres, appelee ANCIEN TESTAMENT et une deuxieme partie de vingt-sept livres, appelee NOUVEAU TESTAMENT, constitue la Sainte Parole de Dieu, l'infaillible regle de foi et de conduite de l'assemblee en general et du chretien en particulier.</p>
                            <p>2. En un Seul Dieu, vrai, vivant et eternel qui s'est revele comme etant Un en Trois Personnes.</p>
                            <p>3. Que l'homme a ete cree pur mais qu'il est tombe dans le peche par la transgression volontaire .</p>
                            <p>4. En le salut en jesus-christ, le Fils de Dieu, qui est mort pour nos peches, fut enseveli et ressucite le troisieme jour.</p>
                            <p>5. En le Bapteme par immersion, ordonne a ceux qui se sont repentis et qui ont recus Jesus-christ comme le Sauveur et Seigneur.</p>
                            <p>6. En les dons du Saint-Esprit et les differents ministeres selon le Nouveau Testament.</p>
                            <p>7. En les dons du Saint-Esprit et les differents ministeres selon le Nouveau Testament.</p>
                            <p>8. En la Sainte Cène, ordonnee a tout croyant jusq'au retour du Seigneur Jesus-christ pour enlever l'eglise.</p>
                            <p>9. En un jugement dernier de ceux qui ne sont pas inscrits dans le livre de la vie et du chatiment Eternel.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h2 class="text-3xl md:text-4xl font-black uppercase italic border-l-8 border-churchOrange pl-6">
                            Notre <span class="text-churchOrange"> Motivation</span>
                        </h2>
                        <p class="text-base md:text-lg text-gray-600 leading-relaxed italic">
                            Notre motivation première est l'amour de Christ qui nous presse. Nous sommes animés par la passion de voir des vies transformées par la puissance de l'Évangile. Chaque âme compte, chaque vie a de la valeur aux yeux de Dieu.
                        </p>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-1">
                        <?php foreach($missionPoints as $point): ?>
                        <div class="flex items-start gap-4 p-6 bg-white rounded-3xl shadow-sm border-b-4 border-churchOrange">
                            <div class="text-churchOrange text-2xl flex-shrink-0"><i class="fas fa-check-double"></i></div>
                            <div>
                                <h4 class="font-black uppercase italic text-sm md:text-base"><?= htmlspecialchars($point['title']) ?></h4>
                                <p class="text-xs md:text-sm text-gray-500"><?= htmlspecialchars($point['description']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="relative mt-12 lg:mt-0 px-4 md:px-0">
                    <div class="aspect-square rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-2xl lg:rotate-3">
                        <img src="https://images.unsplash.com/photo-1504052434569-70ad5836ab65?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-6 -left-4 md:-bottom-10 md:-left-10 bg-churchOrange p-6 md:p-10 rounded-[1.5rem] md:rounded-[2rem] text-white shadow-xl -rotate-6 hidden sm:block">
                        <span class="text-3xl md:text-5xl font-black italic uppercase">3-IN-1</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-24 bg-white text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl md:text-5xl font-black uppercase italic mb-12 md:mb-20 leading-tight">
                Nos <span class="text-churchOrange">Fondements</span> <br class="md:hidden"> Hebdomadaires
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <?php foreach($schedules as $s): ?>
                <div class="p-8 md:p-10 rounded-[2.5rem] md:rounded-[3rem] bg-gray-50 border border-transparent hover:border-churchOrange transition duration-500 group">
                    <div class="text-churchOrange text-3xl md:text-4xl mb-6 group-hover:scale-110 transition flex justify-center"><i class="fas fa-calendar-alt"></i></div>
                    <h4 class="text-lg md:text-xl font-black uppercase italic mb-2"><?= htmlspecialchars($s['event_name']) ?></h4>
                    <p class="text-churchOrange font-bold text-xs uppercase mb-4"><?= $s['day_name'] ?> à <?= date('H:i', strtotime($s['start_time'])) ?></p>
                    <p class="text-gray-500 text-xs md:text-sm italic"><?= htmlspecialchars($s['description'] ?? 'Un temps d\'édification et de prière.') ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-24 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8 md:space-y-12">
                    <h2 class="text-3xl md:text-5xl font-black uppercase italic leading-tight">Venez vivre <br><span class="text-churchOrange">L'Expérience</span></h2>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 md:gap-6">
                            <div class="w-14 h-14 md:w-16 md:h-16 rounded-2xl bg-white shadow-lg flex-shrink-0 flex items-center justify-center text-churchOrange text-xl md:text-2xl">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div>
                                <p class="text-[10px] md:text-sm font-bold uppercase tracking-widest text-gray-400">Siège International</p>
                                <p class="text-base md:text-xl italic font-bold"> Avenue : Muka N°80, Carama, Ntahangwa, Bujumbura, BURUNDI</p>
                            </div>
                        </div>
                    </div>
                    <a href="https://maps.app.goo.gl/9sM7Hn9hbgRKKD5VA" target="_blank" class="w-full sm:w-auto text-center bg-churchOrange text-white px-10 py-4 rounded-full font-black uppercase text-[10px] tracking-[0.2em] shadow-xl hover:scale-105 transition inline-block">
                        Google Map
                    </a>
                </div>
                
                <div class="h-[300px] md:h-[500px] rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-2xl border-4 md:border-8 border-white mt-8 lg:mt-0">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.087822682317!2d29.385873010830394!3d-3.328478296632316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19c181005e7227c3%3A0x5c79683e14147bb3!2sThree%20In%20One%20Church!5e0!3m2!1sfr!2sbi!4v1767941758754!5m2!1sfr!2sbi" 
                        class="w-full h-full border-0" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <?php include './footer.php'; ?>

</body>
</html>
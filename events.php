<?php 
require_once './config.php'; 

// 1. Récupération des programmes hebdomadaires (Schedules)
try {
    $stmtS = $pdo->query("SELECT * FROM schedules ORDER BY FIELD(day_of_week, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'), start_time");
    $weeklyPrograms = $stmtS->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $weeklyPrograms = [];
}

// 2. Récupération des événements spéciaux/annonces (News filtrées par catégorie Événement)
try {
    $stmtE = $pdo->prepare("SELECT * FROM news WHERE category = 'Événement' AND published_at >= CURDATE() ORDER BY published_at ASC");
    $stmtE->execute();
    $specialEvents = $stmtE->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $specialEvents = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda & Événements - Three In One Ministries</title>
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

    <?php include_once './assets/navbar.php'; ?>

    <section class="relative pt-32 pb-20 bg-churchDark overflow-hidden text-center">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <h1 class="text-5xl md:text-7xl font-black text-white uppercase italic tracking-tighter mb-4">
                Agenda & <span class="text-churchOrange">Événements</span>
            </h1>
            <p class="text-gray-400 text-xl font-medium max-w-2xl mx-auto uppercase tracking-widest italic">
                Ne manquez aucun de nos rendez-vous spirituels.
            </p>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-black uppercase italic mb-12 border-l-8 border-churchOrange pl-6">Événements <span class="text-churchOrange">À Venir</span></h2>
            
            <div class="grid lg:grid-cols-2 gap-8">
                <?php if(empty($specialEvents)): ?>
                    <div class="col-span-full p-12 bg-white rounded-[2.5rem] text-center border-2 border-dashed border-gray-200">
                        <p class="text-gray-400 font-bold italic">Aucun événement spécial n'est prévu pour le moment.</p>
                    </div>
                <?php else: foreach($specialEvents as $event): ?>
                    <div class="flex flex-col md:flex-row bg-white rounded-[2.5rem] overflow-hidden shadow-xl hover:shadow-2xl transition duration-500">
                        <div class="md:w-1/3 h-48 md:h-auto relative">
                            <img src="<?= displayBlob($event['image_blob']) ?>" class="absolute inset-0 w-full h-full object-cover">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <span class="text-churchOrange font-black text-[10px] uppercase tracking-widest"><?= date('d F Y', strtotime($event['published_at'])) ?></span>
                            <h3 class="text-2xl font-black uppercase italic my-3"><?= htmlspecialchars($event['title']) ?></h3>
                            <p class="text-gray-500 text-sm italic mb-6"><?= htmlspecialchars($event['summary']) ?></p>
                            <a href="annonces.php" class="text-churchDark font-black text-xs uppercase border-b-2 border-churchOrange pb-1 hover:text-churchOrange transition">En savoir plus</a>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <section class="py-24 bg-churchDark text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-black uppercase italic mb-4">Nos Rendez-vous <span class="text-churchOrange">Réguliers</span></h2>
                <p class="text-gray-400 italic">La saine doctrine dispensée tout au long de la semaine.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if(empty($weeklyPrograms)): ?>
                    <p class="col-span-full text-center text-gray-500 italic">Le programme hebdomadaire sera bientôt mis à jour.</p>
                <?php else: foreach($weeklyPrograms as $prog): ?>
                    <div class="bg-white/5 backdrop-blur-md p-8 rounded-[2.5rem] border border-white/10 hover:border-churchOrange transition group">
                        <div class="text-churchOrange text-3xl mb-6 group-hover:scale-110 transition duration-500">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="text-churchOrange font-black uppercase italic text-sm mb-1"><?= htmlspecialchars($prog['day_of_week']) ?></h4>
                        <p class="text-xl font-bold mb-4 italic uppercase"><?= htmlspecialchars($prog['event_name']) ?></p>
                        <div class="flex items-center gap-2 text-gray-400 text-xs font-bold mb-4">
                            <i class="far fa-calendar-alt"></i> 
                            <?= date('H:i', strtotime($prog['start_time'])) ?> 
                            <?= $prog['end_time'] ? ' - ' . date('H:i', strtotime($prog['end_time'])) : '' ?>
                        </div>
                        <p class="text-gray-500 text-xs italic leading-relaxed">
                            <?= htmlspecialchars($prog['description'] ?? 'Rejoignez-nous pour un moment de transformation.') ?>
                        </p>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    

    <?php include_once './footer.php'; ?>

</body>
</html>
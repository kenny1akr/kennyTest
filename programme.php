<?php 
require_once './config.php'; 

// Liste des jours pour la structure du calendrier
$days_list = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

try {
    $stmt = $pdo->query("SELECT * FROM schedules ORDER BY start_time ASC");
    $all_events = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Organisation des données par jour
    $calendar = [];
    foreach ($days_list as $day) {
        $calendar[$day] = array_filter($all_events, function($e) use ($day) {
            return $e['day_name'] === $day;
        });
    }
} catch (Exception $e) {
    $calendar = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier Hebdo - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .tab-active { border-bottom: 4px solid #FF8C00; color: #1a1a1a; }
    </style>
</head>
<body class="bg-[#fcfcfc] text-gray-800">

    <?php include_once './assets/navbar.php'; ?>

    <header class="pt-32 pb-10 px-6 text-center">
        <span class="text-[10px] font-black uppercase tracking-[0.5em] text-churchOrange">Planning Spirituel</span>
        <h1 class="text-4xl md:text-6xl font-black uppercase italic italic text-churchDark mt-2">Calendrier <span class="text-churchOrange text-outline">Hebdomadaire</span></h1>
    </header>

    <main class="max-w-7xl mx-auto px-4 pb-20">
        
        <div class="sticky top-20 z-40 bg-[#fcfcfc]/90 backdrop-blur-md py-4 mb-10 overflow-x-auto no-scrollbar border-b border-gray-100">
            <div class="flex md:justify-center space-x-4 md:space-x-8 px-2">
                <?php foreach ($days_list as $index => $day): ?>
                    <button onclick="showDay('<?= $day ?>')" id="btn-<?= $day ?>" 
                            class="day-tab px-6 py-2 font-black uppercase italic text-xs tracking-widest text-gray-400 transition-all whitespace-nowrap <?= $day === 'Dimanche' ? 'tab-active' : '' ?>">
                        <?= $day ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="calendar-content" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($calendar as $day => $events): ?>
                <div id="content-<?= $day ?>" class="day-content <?= $day === 'Dimanche' ? '' : 'hidden' ?> space-y-6">
                    
                    <h2 class="text-2xl font-black uppercase italic text-churchOrange mb-6 flex items-center gap-3">
                        <i class="fas fa-calendar-day"></i> <?= $day ?>
                    </h2>

                    <?php if (empty($events)): ?>
                        <div class="bg-white p-10 rounded-[2rem] border-2 border-dashed border-gray-100 text-center text-gray-400 italic text-sm">
                            Pas de programme officiel ce jour.
                        </div>
                    <?php else: foreach ($events as $prog): ?>
                        <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-50 hover:shadow-xl transition-all group relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-churchDark text-white px-6 py-2 rounded-bl-[1.5rem] font-black italic text-[10px]">
                                <?= date('H:i', strtotime($prog['start_time'])) ?>
                            </div>

                            <div class="pt-4">
                                <span class="text-[9px] font-black uppercase text-churchOrange tracking-widest"><?= htmlspecialchars($prog['day_name']) ?></span>
                                <h3 class="text-xl font-black uppercase italic text-churchDark mt-1 group-hover:text-churchOrange transition">
                                    <?= htmlspecialchars($prog['event_name']) ?>
                                </h3>
                                <p class="text-gray-500 text-xs mt-3 leading-relaxed">
                                    <?= htmlspecialchars($prog['description']) ?>
                                </p>
                                
                                <div class="mt-6 flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase">
                                        <i class="fas fa-map-marker-alt text-churchOrange"></i> Carama, avenue : Muka N° 80
                                    </div>
                                    <i class="fas fa-chevron-right text-gray-100 group-hover:text-churchOrange transition"></i>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>

                </div>
            <?php endforeach; ?>
        </div>

    </main>

    <script>
        function showDay(day) {
            // Cacher tous les contenus
            document.querySelectorAll('.day-content').forEach(el => el.classList.add('hidden'));
            // Retirer l'état actif des boutons
            document.querySelectorAll('.day-tab').forEach(el => el.classList.remove('tab-active'));
            
            // Afficher le jour sélectionné
            document.getElementById('content-' + day).classList.remove('hidden');
            // Activer le bouton
            document.getElementById('btn-' + day).classList.add('tab-active');

            // Scroll fluide vers le contenu sur mobile
            if (window.innerWidth < 768) {
                window.scrollTo({ top: 300, behavior: 'smooth' });
            }
        }
        
        // Par défaut au chargement, on peut forcer l'affichage de "Dimanche"
        window.onload = () => showDay('Dimanche');
    </script>

    <?php include_once './footer.php'; ?>
</body>
</html>
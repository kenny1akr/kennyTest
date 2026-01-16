<?php
session_start();
require_once '../config.php';

// Protection de la session admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

/** * RÉCUPÉRATION DES DONNÉES RÉELLES 
 */
try {
    // 1. Statistiques Globales (Basé sur ton fichier SQL)
    $stats = [
        'membres'   => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?: 0,
        'messages'  => $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn() ?: 0, 
        'videos'    => $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn() ?: 0,
        'news'      => $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn() ?: 0
    ];

    // 2. Activité Récente (Uniformisation des colonnes pour le UNION)
    $recent_query = "
        (SELECT full_name as label, created_at as date_act, 'member' as type FROM users)
        UNION 
        (SELECT title as label, published_at as date_act, 'news' as type FROM news)
        ORDER BY date_act DESC LIMIT 5
    ";
    $recent_activity = $pdo->query($recent_query)->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $db_error = $e->getMessage();
    // Valeurs par défaut pour éviter que la page plante
    $stats = ['membres' => 0, 'messages' => 0, 'videos' => 0, 'news' => 0];
    $recent_activity = [];
}

// Menu Sidebar
$menu_items = [
    ['label' => 'About', 'icon' => 'fas fa-info-circle', 'url' => 'admin_about.php'],
    ['label' => 'Annonces', 'icon' => 'fas fa-bullhorn', 'url' => 'admin_annonces.php'],
    ['label' => 'Archive', 'icon' => 'fas fa-archive', 'url' => 'admin_archive.php'],
    ['label' => 'Membres (Auth)', 'icon' => 'fas fa-user-shield', 'url' => 'admin_auth.php'],
    ['label' => 'Cellules', 'icon' => 'fas fa-home', 'url' => 'admin_cellules.php'],
    ['label' => 'Messagerie GRP', 'icon' => 'fas fa-comments', 'url' => 'admin_messagerie.php'],
    ['label' => 'Contact Page', 'icon' => 'fas fa-envelope', 'url' => 'admin_contact.php'],
    ['label' => 'Donation', 'icon' => 'fas fa-hand-holding-usd', 'url' => 'admin_donation.php'],
    ['label' => 'Events', 'icon' => 'fas fa-calendar-alt', 'url' => 'admin_events.php'],
    ['label' => 'Planning', 'icon' => 'fas fa-clock', 'url' => 'admin_schedules.php'],
    ['label' => 'News', 'icon' => 'fas fa-newspaper', 'url' => 'admin_news.php'],
    ['label' => 'Pastorat', 'icon' => 'fas fa-user-tie', 'url' => 'admin_pastorat.php'],
    ['label' => 'Videos', 'icon' => 'fas fa-play-circle', 'url' => 'admin_videos.php'],
    ['label' => 'Audience & Visites', 'icon' => 'fas fa-chart-line', 'url' => 'admin_analytics.php'],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TIOM - Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .sidebar-link:hover { background: rgba(255, 140, 0, 0.1); border-right: 4px solid #FF8C00; color: white; }
        .active-link { background: rgba(255, 140, 0, 0.15); border-right: 4px solid #FF8C00; color: white; }
    </style>
</head>
<body class="bg-gray-50 flex">

    <aside class="w-64 bg-churchDark h-screen sticky top-0 flex flex-col shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-white/5 flex items-center gap-3">
            <img src="../logo.png" class="h-8 bg-white p-1 rounded-md" onerror="this.src='https://via.placeholder.com/50'">
            <span class="text-white font-black uppercase italic text-xs tracking-tighter">TIOM <span class="text-churchOrange">Admin</span></span>
        </div>

        <nav class="flex-1 overflow-y-auto no-scrollbar py-4">
            <?php foreach($menu_items as $item): ?>
            <a href="<?= $item['url'] ?>" class="sidebar-link flex items-center gap-4 px-6 py-3.5 text-gray-400 transition-all font-bold italic text-[11px] uppercase tracking-widest">
                <i class="<?= $item['icon'] ?> w-4"></i> <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="p-6 border-t border-white/5">
            <a href="logout.php" class="text-red-500 font-black uppercase italic text-[10px] tracking-widest flex items-center gap-2 hover:text-red-400 transition">
                <i class="fas fa-power-off"></i> Déconnexion
            </a>
        </div>
    </aside>

    <main class="flex-1 p-10 h-screen overflow-y-auto">
        
        <?php if(isset($db_error)): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 text-xs font-bold border-l-4 border-red-500">
                <i class="fas fa-exclamation-triangle mr-2"></i> ERREUR SQL : <?= htmlspecialchars($db_error) ?>
            </div>
        <?php endif; ?>

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black text-churchDark uppercase italic tracking-tighter">Console de <span class="text-churchOrange">Gestion</span></h1>
                <p class="text-gray-400 text-[10px] font-bold uppercase italic mt-1 italic">
                    Connecté : <span class="text-churchDark"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </p>
            </div>
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-3">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black uppercase italic">Serveur Live</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-4 border-churchOrange">
                <p class="text-[10px] font-black text-gray-400 uppercase italic">Membres Actifs</p>
                <p class="text-3xl font-black text-churchDark italic mt-1"><?= $stats['membres'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-4 border-blue-500">
                <p class="text-[10px] font-black text-gray-400 uppercase italic">Vidéos Publiées</p>
                <p class="text-3xl font-black text-churchDark italic mt-1"><?= $stats['videos'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-4 border-red-500">
                <p class="text-[10px] font-black text-gray-400 uppercase italic">Messages Reçus</p>
                <p class="text-3xl font-black text-churchDark italic mt-1"><?= $stats['messages'] ?></p>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-md border-l-4 border-purple-500">
                <p class="text-[10px] font-black text-gray-400 uppercase italic">Total News</p>
                <p class="text-3xl font-black text-churchDark italic mt-1"><?= $stats['news'] ?></p>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-[3rem] p-8 shadow-xl border border-gray-100">
                <h3 class="text-lg font-black uppercase italic text-churchDark mb-6 flex items-center gap-3">
                    <i class="fas fa-history text-churchOrange"></i> Historique Récent
                </h3>
                <div class="space-y-4">
                    <?php if(empty($recent_activity)): ?>
                        <p class="text-sm italic text-gray-400 py-10 text-center uppercase font-bold">Aucune activité en base de données.</p>
                    <?php else: foreach($recent_activity as $act): ?>
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-gray-100 hover:bg-white transition group">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-[10px] font-bold shadow-sm <?= $act['type'] == 'news' ? 'bg-churchOrange' : 'bg-blue-500' ?>">
                                    <i class="fas <?= $act['type'] == 'news' ? 'fa-newspaper' : 'fa-user-plus' ?>"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-black uppercase italic text-churchDark"><?= htmlspecialchars($act['label']) ?></p>
                                    <p class="text-[9px] text-gray-400 uppercase font-black tracking-widest"><?= $act['type'] == 'news' ? 'Annonce publiée' : 'Nouveau membre' ?></p>
                                </div>
                            </div>
                            <p class="text-[9px] text-gray-400 font-black italic"><?= date('d/m/Y', strtotime($act['date_act'])) ?></p>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <div class="bg-churchDark rounded-[3rem] p-8 shadow-2xl text-white">
                <h3 class="text-lg font-black uppercase italic mb-6">Action <span class="text-churchOrange">Express</span></h3>
                <div class="grid grid-cols-1 gap-4">
                    <a href="admin_news.php?action=add" class="flex items-center gap-4 p-4 bg-white/5 rounded-2xl border border-white/10 hover:bg-churchOrange transition group">
                        <i class="fas fa-newspaper text-churchOrange group-hover:text-white"></i>
                        <span class="text-[10px] font-black uppercase italic tracking-widest">Nouvelle News</span>
                    </a>
                    <a href="admin_videos.php?action=add" class="flex items-center gap-4 p-4 bg-white/5 rounded-2xl border border-white/10 hover:bg-churchOrange transition group">
                        <i class="fas fa-video text-churchOrange group-hover:text-white"></i>
                        <span class="text-[10px] font-black uppercase italic tracking-widest">Ajouter Vidéo</span>
                    </a>
                    <a href="admin_schedules.php" class="flex items-center gap-4 p-4 bg-white/5 rounded-2xl border border-white/10 hover:bg-churchOrange transition group text-white">
                        <i class="fas fa-clock text-churchOrange group-hover:text-white"></i>
                        <span class="text-[10px] font-black uppercase italic tracking-widest">Planning Église</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
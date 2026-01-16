<?php 
require_once 'config.php'; 

// Récupération de toutes les annonces depuis la table 'news' (ou 'church_news' selon votre choix)
try {
    $stmt = $pdo->query("SELECT * FROM news ORDER BY published_at DESC");
    $annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $annonces = [];
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flux d'Annonces - TIOM</title>
    <style>
        .content-collapsed {
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Nombre de lignes maximum */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .content-expanded {
            display: block;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', fbGray: '#f0f2f5', fbBlue: '#1877f2' } } }
        }
    </script>
</head>
<body class="bg-[#f0f2f5] text-gray-900 font-sans">

    <?php include './assets/navbar.php'; ?>

    <div class="max-w-2xl mx-auto pt-24 pb-12 px-4">
        <div class="space-y-6">

            <?php if (empty($annonces)): ?>
                <div class="bg-white p-12 rounded-xl shadow-sm text-center">
                    <i class="fas fa-newspaper text-gray-200 text-6xl mb-4"></i>
                    <p class="text-gray-500 font-bold uppercase italic">Aucune annonce pour le moment</p>
                </div>
            <?php else: foreach ($annonces as $annonce): ?>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    <div class="flex items-center gap-3 p-4">
                        <div class="w-10 h-10 rounded-full bg-churchOrange flex items-center justify-center text-white shadow-inner">
                            <i class="fas fa-church text-sm"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-sm uppercase italic tracking-tighter">Three In One Ministries</h3>
                            <p class="text-[10px] text-gray-500 font-bold uppercase"><?= date('d M à H:i', strtotime($annonce['published_at'])) ?></p>
                        </div>
                    </div>

                    <div class="px-4 pb-2">
                                <h2 class="text-xl font-black uppercase italic text-churchOrange mb-2 leading-none">
                                    <?= htmlspecialchars($annonce['title']) ?>
                                </h2>
                                
                                <div class="relative">
                                    <p id="text-<?= $annonce['id'] ?>" class="content-collapsed text-gray-700 text-sm whitespace-pre-wrap leading-relaxed transition-all duration-500">
                                        <?= htmlspecialchars($annonce['content']) ?>
                                    </p>
                                    
                                    <?php if (strlen($annonce['content']) > 120): ?>
                                        <button onclick="toggleText(<?= $annonce['id'] ?>)" 
                                                id="btn-<?= $annonce['id'] ?>"
                                                class="mt-1 text-[10px] font-black uppercase tracking-widest text-churchDark hover:text-churchOrange transition-colors flex items-center gap-1">
                                            <span>Lire la suite</span>
                                            <i class="fas fa-chevron-down text-[8px]"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                    </div>

                    <?php if (!empty($annonce['image_blob'])): ?>
                        <div class="mt-4 bg-gray-100 border-y border-gray-100 flex justify-center">
                            <img src="<?= htmlspecialchars($annonce['image_blob']) ?>" 
                                 class="max-w-full h-auto max-h-[700px] object-contain shadow-inner" 
                                 alt="Image de l'annonce"
                                 onerror="this.src='https://via.placeholder.com/800x400?text=Image+Non+Trouvée'">
                        </div>
                    <?php endif; ?>

                    <div class="p-4 border-t border-gray-50 flex justify-between items-center bg-gray-50/30">
                        <div class="flex items-center gap-1">
                            <span class="bg-churchOrange text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] shadow-sm"><i class="fas fa-check"></i></span>
                            <span class="text-[10px] font-black uppercase text-gray-400 ml-1">Annonce Officielle</span>
                        </div>
                        <a href="plus_new.php?id=<?= $annonce['id'] ?>" class="text-[10px] font-black uppercase tracking-widest text-churchOrange hover:underline">
                            Voir les détails <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

            <?php endforeach; endif; ?>

        </div>
    </div>
</body>
</html>
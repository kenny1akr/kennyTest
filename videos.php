<?php 
require_once './config.php'; 

// Récupération des vidéos
$stmt = $pdo->query("SELECT * FROM videos ORDER BY published_at DESC");
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction pour extraire l'ID YouTube et générer la miniature
function getYoutubeThumb($url) {
    $video_id = '';
    if (strpos($url, 'v=') !== false) {
        // Format : youtube.com/watch?v=ID
        parse_str(parse_url($url, PHP_URL_QUERY), $vars);
        $video_id = $vars['v'] ?? '';
    } elseif (strpos($url, 'youtu.be/') !== false) {
        // Format : youtu.be/ID
        $video_id = substr($url, strrpos($url, '/') + 1);
    }

    // Retourne la version "Max Resolution" de YouTube, sinon une version standard
    if (!empty($video_id)) {
        return "https://img.youtube.com/vi/$video_id/maxresdefault.jpg";
    }
    
    // Image par défaut si l'URL est invalide
    return "assets/default_thumb.jpg"; 
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Médiathèque - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">
    <?php include './assets/navbar.php'; ?>

    <section class="pt-24 md:pt-32 pb-20 px-4 md:px-6">
        <div class="max-w-7xl mx-auto">
            <header class="mb-10 md:mb-16">
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-churchOrange">Médiathèque</span>
                <h1 class="text-3xl md:text-5xl font-black text-churchDark uppercase italic mt-2">
                    Archives <span class="text-churchOrange text-outline">Vidéo</span>
                </h1>
            </header>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-10">
                <?php foreach($videos as $v): 
                    // On génère la miniature à la volée depuis l'URL YouTube stockée en BD
                    $thumb = getYoutubeThumb($v['video_url']); 
                ?>
                <a href="watch.php?id=<?= $v['id'] ?>" class="group block bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500">
                    
                    <div class="relative aspect-video overflow-hidden bg-churchDark">
                        <img src="<?= $thumb ?>" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                             alt="<?= htmlspecialchars($v['title']) ?>"
                             onerror="this.src='https://img.youtube.com/vi/<?= basename($thumb, '/maxresdefault.jpg') ?>/0.jpg'">
                        
                        <span class="absolute bottom-3 right-3 bg-black/80 text-white text-[9px] font-black px-2 py-1 rounded-md">
                            <?= $v['duration'] ?>
                        </span>

                        <div class="absolute inset-0 bg-churchOrange/20 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-2xl">
                                <i class="fas fa-play text-churchOrange ml-1"></i>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex gap-4">
                            <div class="shrink-0 w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-churchOrange">
                                <i class="fas fa-video text-xs"></i>
                            </div>
                            <div>
                                <h3 class="font-black text-sm md:text-base text-churchDark group-hover:text-churchOrange transition line-clamp-2 uppercase italic leading-tight">
                                    <?= htmlspecialchars($v['title']) ?>
                                </h3>
                                <p class="text-[9px] text-gray-400 uppercase font-bold mt-3 tracking-widest">
                                    <span class="text-churchOrange"><?= $v['category'] ?></span> • <?= number_format($v['views']) ?> vues
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</body>
</html>
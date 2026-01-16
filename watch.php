<?php
require_once './config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
$stmt->execute([$id]);
$current_video = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$current_video) {
    header('Location: videos.php');
    exit;
}

// Incrémenter les vues
$pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?")->execute([$id]);

// Suggestions
$stmtSide = $pdo->prepare("SELECT * FROM videos WHERE id != ? LIMIT 6");
$stmtSide->execute([$id]);
$suggested = $stmtSide->fetchAll(PDO::FETCH_ASSOC);

// Correction URL Embed
$video_url = $current_video['video_url'];
if (strpos($video_url, 'youtube.com/watch?v=') !== false) {
    $embed_url = str_replace("watch?v=", "embed/", $video_url);
} elseif (strpos($video_url, 'youtu.be/') !== false) {
    $video_id = substr($video_url, strrpos($video_url, '/') + 1);
    $embed_url = "https://www.youtube.com/embed/" . $video_id;
} else {
    $embed_url = $video_url; // Déjà un format embed ou autre
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($current_video['title']) ?> - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-white">
    <?php include './assets/navbar.php'; ?>

    <main class="pt-20 md:pt-28">
        <div class="max-w-[1400px] mx-auto px-0 md:px-6">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <div class="flex-1">
                    <div class="aspect-video w-full bg-black md:rounded-[2rem] overflow-hidden shadow-2xl">
                        <iframe class="w-full h-full" src="<?= $embed_url ?>" 
                                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>

                    <div class="p-6 md:px-0">
                        <span class="bg-orange-100 text-churchOrange px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                            <?= $current_video['category'] ?>
                        </span>
                        <h1 class="text-2xl md:text-4xl font-black uppercase italic text-churchDark mt-4 leading-tight">
                            <?= htmlspecialchars($current_video['title']) ?>
                        </h1>
                        
                        <div class="flex items-center justify-between mt-6 pb-6 border-b border-gray-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-churchDark rounded-2xl flex items-center justify-center">
                                    <img src="./assets/logo.png" class="w-8">
                                </div>
                                <div>
                                    <p class="font-black uppercase italic text-sm">TIOM TV</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase"><?= number_format($current_video['views']) ?> vues</p>
                                </div>
                            </div>
                            <button class="bg-gray-100 p-4 rounded-2xl hover:bg-churchOrange hover:text-white transition">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-[400px] p-6 lg:p-0">
                    <h3 class="font-black uppercase italic text-gray-400 text-xs tracking-widest mb-6">Prochaines Vidéos</h3>
                    <div class="space-y-4">
                        <?php foreach($suggested as $s): ?>
                        <a href="watch.php?id=<?= $s['id'] ?>" class="flex gap-4 group">
                            <div class="relative w-32 md:w-40 h-20 md:h-24 shrink-0 rounded-xl overflow-hidden shadow-md">
                                <img src="<?= $s['thumbnail_url'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <span class="absolute bottom-1 right-1 bg-black/70 text-[8px] text-white px-1 rounded font-bold"><?= $s['duration'] ?></span>
                            </div>
                            <div class="flex flex-col justify-center">
                                <h4 class="font-black text-xs md:text-sm text-churchDark leading-snug line-clamp-2 group-hover:text-churchOrange transition uppercase italic">
                                    <?= htmlspecialchars($s['title']) ?>
                                </h4>
                                <p class="text-[9px] text-gray-400 mt-2 font-bold uppercase tracking-tighter italic">
                                    <?= $s['category'] ?>
                                </p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>
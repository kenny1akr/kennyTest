<?php 
require_once './config.php'; 
if(!isset($_GET['id'])) { header("Location: archives.php"); exit; }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM archives WHERE id = ?");
$stmt->execute([$id]);
$archive = $stmt->fetch();

if(!$archive) { echo "Archive introuvable"; exit; }

$img_stmt = $pdo->prepare("SELECT image_path FROM archive_images WHERE archive_id = ?");
$img_stmt->execute([$id]);
$photos = $img_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $archive['title'] ?> - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }</script>
</head>
<body class="bg-white">

    <div class="max-w-5xl mx-auto px-4 md:px-6 py-8 md:py-16">
        <a href="archives.php" class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-churchOrange transition mb-8">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux archives
        </a>

        <div class="mb-10 md:mb-16">
            <h1 class="text-3xl md:text-6xl font-black uppercase italic text-churchDark leading-none mb-6"><?= htmlspecialchars($archive['title']) ?></h1>
            <div class="flex flex-wrap items-center gap-3 md:gap-6 text-[9px] md:text-xs font-black uppercase italic text-gray-400">
                <span class="bg-churchDark text-white px-3 py-1 rounded-full not-italic tracking-widest">Pr. <?= htmlspecialchars($archive['pastor_name']) ?></span>
                <span class="hidden md:inline">•</span>
                <span>Publié le <?= date('d/m/Y', strtotime($archive['created_at'])) ?></span>
            </div>
        </div>

        <div class="bg-gray-50 p-6 md:p-10 rounded-[2rem] md:rounded-[3rem] mb-12 border-l-8 border-churchOrange">
            <p class="text-sm md:text-xl text-gray-600 leading-relaxed italic font-medium">
                <?= nl2br(htmlspecialchars($archive['summary'])) ?>
            </p>
        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-8">
            <?php foreach($photos as $p): ?>
                <div class="rounded-2xl md:rounded-[2.5rem] overflow-hidden shadow-lg bg-gray-100 group">
                    <img src="<?= htmlspecialchars($p['image_path']) ?>" 
                         class="w-full h-auto min-h-[250px] object-cover group-hover:scale-105 transition duration-700" 
                         loading="lazy">
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-20 pt-10 border-t border-gray-100 text-center">
            <p class="text-[10px] font-black uppercase text-gray-300 tracking-[0.5em]">Three In One Ministries Archive Service</p>
        </div>
    </div>

</body>
</html>
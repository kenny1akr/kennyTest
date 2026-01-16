<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) { die("Cette actualité n'existe pas."); }

$other_news = $pdo->prepare("SELECT id, title, published_at, image_blob FROM news WHERE id != ? ORDER BY published_at DESC LIMIT 4");
$other_news->execute([$id]);
$others = $other_news->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($news['title']) ?> - TIOM</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/photoswipe/5.4.2/photoswipe.min.css">
    <script type="module">
        import PhotoSwipeLightbox from 'https://cdnjs.cloudflare.com/ajax/libs/photoswipe/5.4.2/photoswipe-lightbox.esm.min.js';
        const lightbox = new PhotoSwipeLightbox({
            gallery: '#gallery-container',
            children: 'a',
            pswpModule: () => import('https://cdnjs.cloudflare.com/ajax/libs/photoswipe/5.4.2/photoswipe.esm.min.js')
        });
        lightbox.init();
    </script>

    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-white font-sans">

    <nav class="py-6 sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black uppercase italic tracking-tighter">TIOM<span class="text-churchOrange">.</span></a>
            <a href="index.php#annonces" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-churchDark transition">
                <i class="fas fa-arrow-left mr-2"></i> Retour
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-12">
        
        <div class="mb-12">
            <span class="text-churchOrange font-black uppercase text-[10px] tracking-[0.3em]">Annonce Officielle</span>
            <h1 class="text-4xl md:text-7xl font-black text-churchDark uppercase italic leading-[0.9] mt-4 mb-6 tracking-tighter">
                <?= htmlspecialchars($news['title']) ?>
            </h1>
            <div class="flex items-center gap-4 text-gray-400 font-bold text-[10px] uppercase">
                <span>Par <?= htmlspecialchars($news['author'] ?? 'Administration') ?></span>
                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                <span><?= date('d F Y', strtotime($news['published_at'])) ?></span>
            </div>
        </div>

        <div id="gallery-container" class="mb-16">
            <?php if(!empty($news['image_blob'])): ?>
                <a href="<?= htmlspecialchars($news['image_blob']) ?>" 
                   data-pswp-width="1920" 
                   data-pswp-height="1080" 
                   target="_blank"
                   class="block group relative rounded-[2rem] md:rounded-[4rem] overflow-hidden bg-gray-50 shadow-sm hover:shadow-2xl transition-all duration-700">
                    
                    <img src="<?= htmlspecialchars($news['image_blob']) ?>" 
                         class="w-full h-auto block group-hover:scale-[1.01] transition duration-700" 
                         alt="<?= htmlspecialchars($news['title']) ?>">
                    
                    <div class="absolute inset-0 bg-churchDark/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <div class="bg-white p-6 rounded-full shadow-2xl scale-75 group-hover:scale-100 transition-transform duration-500">
                            <i class="fas fa-expand text-churchDark text-2xl"></i>
                        </div>
                    </div>
                </a>
                <p class="mt-6 text-center text-gray-400 text-[9px] font-black uppercase tracking-[0.5em]">
                    <i class="fas fa-mouse-pointer mr-2"></i> Cliquez pour agrandir et zoomer
                </p>
            <?php endif; ?>
        </div>

        <div class="grid lg:grid-cols-12 gap-16">
            <div class="lg:col-span-8">
                <div class="text-xl md:text-2xl text-churchDark leading-relaxed font-medium italic whitespace-pre-line">
                    <?= htmlspecialchars($news['content']) ?>
                </div>

                <div class="mt-20 pt-10 border-t border-gray-100">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Partager cette annonce</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center text-churchDark hover:bg-churchOrange hover:text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center text-churchDark hover:bg-churchOrange hover:text-white transition-all"><i class="fab fa-whatsapp text-lg"></i></a>
                        <a href="#" class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center text-churchDark hover:bg-churchOrange hover:text-white transition-all"><i class="fas fa-link"></i></a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-32">
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-8 tracking-tighter">À lire <span class="text-churchOrange">aussi</span></h3>
                    <div class="space-y-8">
                        <?php foreach($others as $other): ?>
                        <a href="plus_new.php?id=<?= $other['id'] ?>" class="group block">
                            <div class="flex gap-4 items-start">
                                <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-100 border border-gray-100">
                                    <img src="<?= htmlspecialchars($other['image_blob']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                </div>
                                <div>
                                    <h4 class="font-black text-xs uppercase italic text-churchDark leading-tight group-hover:text-churchOrange transition line-clamp-2">
                                        <?= htmlspecialchars($other['title']) ?>
                                    </h4>
                                    <span class="text-[8px] font-bold text-gray-400 uppercase mt-2 block"><?= date('d/m/Y', strtotime($other['published_at'])) ?></span>
                                </div>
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
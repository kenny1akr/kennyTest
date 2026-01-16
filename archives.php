<?php 
require_once './config.php'; 
$archives = $pdo->query("SELECT * FROM archives ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Souvenirs - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-[#f0f2f5] min-h-screen">
    
    <?php include_once './assets/navbar.php'; ?>

    <main class="pt-24 md:pt-32 pb-12 px-4">
        <div class="max-w-2xl mx-auto mb-10 text-center">
            <h1 class="text-3xl md:text-5xl font-black uppercase italic text-churchDark">Nos <span class="text-churchOrange">Archives</span></h1>
            <p class="text-gray-400 font-bold uppercase text-[9px] md:text-[10px] tracking-[0.3em] mt-4">Revivez les moments forts du ministère</p>
        </div>

        <div class="max-w-2xl mx-auto space-y-8">
            <?php foreach($archives as $arc): 
                $img_stmt = $pdo->prepare("SELECT image_path FROM archive_images WHERE archive_id = ? LIMIT 5");
                $img_stmt->execute([$arc['id']]);
                $imgs = $img_stmt->fetchAll();
                $total = count($imgs);
            ?>
            <a href="archive_detail.php?id=<?= $arc['id'] ?>" class="block bg-white rounded-[2rem] md:rounded-[3rem] shadow-xl overflow-hidden hover:scale-[1.01] transition-transform duration-300">
                <div class="p-6 md:p-8">
                    <h2 class="text-xl md:text-2xl font-black uppercase italic text-churchDark leading-tight mb-2"><?= htmlspecialchars($arc['title']) ?></h2>
                    <p class="text-gray-500 text-xs md:text-sm line-clamp-2 italic mb-6"><?= htmlspecialchars($arc['summary']) ?></p>

                    <?php if($total > 0): ?>
                        <div class="grid grid-cols-4 gap-2 h-48 md:h-64 rounded-2xl overflow-hidden">
                            <div class="col-span-3 h-full">
                                <img src="<?= htmlspecialchars($imgs[0]['image_path']) ?>" class="w-full h-full object-cover" alt="Cover">
                            </div>
                            <div class="col-span-1 grid grid-rows-2 gap-2 h-full">
                                <?php for($i=1; $i < min(3, $total); $i++): ?>
                                    <div class="relative h-full">
                                        <img src="<?= htmlspecialchars($imgs[$i]['image_path']) ?>" class="w-full h-full object-cover">
                                        <?php if($i == 2 && $total > 3): ?>
                                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center text-white text-xs font-bold">+<?= $total - 3 ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-5 bg-gray-50 flex justify-between items-center border-t border-gray-100">
                    <span class="text-[8px] md:text-[9px] font-black uppercase text-gray-400 tracking-tighter">Par <?= htmlspecialchars($arc['pastor_name']) ?></span>
                    <span class="text-churchOrange font-black italic uppercase text-[10px]">Voir l'album <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
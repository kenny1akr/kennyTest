<?php 
require_once './config.php'; 

// 1. Récupération des articles de presse (News)
try {
    // On récupère les articles, les plus récents en premier
    $stmt = $pdo->query("SELECT * FROM church_news ORDER BY published_at DESC");
    $all_news = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $all_news = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal & Actualités - Three In One Ministries</title>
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

    <header class="pt-32 pb-16 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end gap-6">
                <div>
                    <span class="text-churchOrange font-black uppercase tracking-[0.3em] text-[10px]">The Spiritual Gazette</span>
                    <h1 class="text-5xl md:text-7xl font-black text-churchDark uppercase italic tracking-tighter mt-2">
                        News <span class="text-churchOrange">&</span> Presse
                    </h1>
                </div>
                <div class="text-right hidden md:block">
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Édition du</p>
                    <p class="text-xl font-black italic"><?= date('d F Y') ?></p>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid lg:grid-cols-3 gap-12">
            
            <div class="lg:col-span-2 space-y-16">
                <?php if(empty($all_news)): ?>
                    <div class="py-20 text-center border-2 border-dashed rounded-[3rem]">
                        <p class="italic text-gray-400">Aucun article n'est disponible dans cette édition.</p>
                    </div>
                <?php else: foreach($all_news as $news): ?>
                    <article class="group">
                        <div class="flex flex-col gap-8">
                            <?php if($news['image_blob']): ?>
                            <div class="w-full h-[400px] overflow-hidden rounded-[2.5rem] shadow-2xl">
                                <img src="<?= displayBlob($news['image_blob']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            </div>
                            <?php endif; ?>

                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="bg-churchOrange text-white text-[9px] font-black px-3 py-1 rounded-full uppercase tracking-widest">
                                        <?= htmlspecialchars($news['category']) ?>
                                    </span>
                                    <span class="text-gray-400 text-[10px] font-bold uppercase italic">
                                        Par <?= htmlspecialchars($news['author']) ?> • <?= date('d.m.Y', strtotime($news['published_at'])) ?>
                                    </span>
                                </div>
                                
                                <h2 class="text-3xl md:text-4xl font-black text-churchDark uppercase italic leading-none group-hover:text-churchOrange transition">
                                    <?= htmlspecialchars($news['title']) ?>
                                </h2>
                                
                                <p class="text-lg text-gray-500 italic font-medium leading-relaxed">
                                    <?= htmlspecialchars($news['subtitle']) ?>
                                </p>

                                <div class="prose prose-gray max-w-none text-gray-600 line-clamp-3 italic">
                                    <?= nl2br(htmlspecialchars(substr($news['content'], 0, 300))) ?>...
                                </div>

                                <a href="news_detail.php?id=<?= $news['id'] ?>" class="inline-block mt-4 text-xs font-black uppercase tracking-widest border-b-2 border-churchOrange pb-1 hover:text-churchOrange transition">
                                    Lire la suite de l'article
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; endif; ?>
            </div>

            <aside class="space-y-12">
                <div class="bg-churchDark p-8 rounded-[2.5rem] text-white">
                    <h3 class="text-xl font-black uppercase italic mb-6 border-b border-white/10 pb-4 text-churchOrange">Dernières Minutes</h3>
                    <div class="space-y-6">
                        <?php 
                        // On affiche les 3 derniers titres
                        $recent_titles = array_slice($all_news, 0, 3);
                        foreach($recent_titles as $rt): 
                        ?>
                        <div class="group cursor-pointer">
                            <p class="text-[9px] font-bold text-gray-500 uppercase"><?= date('H:i', strtotime($rt['published_at'])) ?></p>
                            <h4 class="text-sm font-bold italic group-hover:text-churchOrange transition"><?= htmlspecialchars($rt['title']) ?></h4>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-orange-50 p-8 rounded-[2.5rem] border border-orange-100">
                    <i class="fas fa-paper-plane text-churchOrange text-3xl mb-4"></i>
                    <h3 class="text-xl font-black uppercase italic mb-2 text-churchDark">Abonnement</h3>
                    <p class="text-sm italic text-gray-600 mb-6">Recevez le journal de l'église directement dans votre boîte mail.</p>
                    <input type="email" placeholder="Votre email" class="w-full px-5 py-3 rounded-xl bg-white border-none focus:ring-2 focus:ring-churchOrange mb-4 italic text-sm">
                    <button class="w-full bg-churchDark text-white py-3 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-churchOrange transition">S'abonner</button>
                </div>
            </aside>

        </div>
    </main>

    <?php include_once './footer.php'; ?>

</body>
</html>
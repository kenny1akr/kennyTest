<?php 
require_once './config.php'; 

// 1. Récupération de l'ID de l'article
$news_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = null;

if ($news_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM church_news WHERE id = ?");
    $stmt->execute([$news_id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $article ? htmlspecialchars($article['title']) : 'Article introuvable' ?> - TIOM News</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
</head>
<body class="bg-white">

    <?php include './assets/navbar.php'; ?>

    <?php if (!$article): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Article introuvable',
                text: "Cet article n'existe plus ou a été déplacé.",
                confirmButtonColor: '#FF8C00'
            }).then(() => { window.location.href = 'news.php'; });
        </script>
    <?php else: ?>

    <article class="pt-32 pb-24">
        <div class="max-w-4xl mx-auto px-6">
            
            <div class="text-center mb-12">
                <a href="news.php" class="text-churchOrange text-[10px] font-black uppercase tracking-[0.3em] mb-8 inline-block hover:opacity-70">
                    <i class="fas fa-arrow-left mr-2"></i> Retour au journal
                </a>
                <div class="flex items-center justify-center gap-4 mb-6">
                    <span class="bg-churchOrange text-white text-[9px] font-black px-4 py-1 rounded-full uppercase italic">
                        <?= htmlspecialchars($article['category']) ?>
                    </span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-churchDark uppercase italic leading-none mb-6">
                    <?= htmlspecialchars($article['title']) ?>
                </h1>
                <p class="text-xl md:text-2xl text-gray-500 italic font-medium leading-tight max-w-2xl mx-auto">
                    "<?= htmlspecialchars($article['subtitle']) ?>"
                </p>
            </div>

            <?php if($article['image_blob']): ?>
            <div class="mb-16 rounded-[3rem] overflow-hidden shadow-2xl h-[500px]">
                <img src="<?= displayBlob($article['image_blob']) ?>" class="w-full h-full object-cover">
            </div>
            <?php endif; ?>

            <div class="flex flex-col md:flex-row gap-12">
                <div class="md:w-1/4">
                    <div class="sticky top-32 p-6 border-l-4 border-churchOrange bg-gray-50 rounded-r-2xl">
                        <p class="text-[10px] font-black uppercase text-gray-400 mb-1">Rédigé par</p>
                        <p class="font-bold text-churchDark italic mb-4"><?= htmlspecialchars($article['author']) ?></p>
                        <p class="text-[10px] font-black uppercase text-gray-400 mb-1">Publié le</p>
                        <p class="font-bold text-churchDark italic"><?= date('d M. Y', strtotime($article['published_at'])) ?></p>
                    </div>
                </div>

                <div class="md:w-3/4">
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed italic space-y-6">
                        <?= nl2br($article['content']) ?>
                    </div>

                    <div class="mt-16 pt-8 border-t border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-churchDark rounded-full flex items-center justify-center text-churchOrange">
                            <i class="fas fa-cross"></i>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">
                            Service de Presse - Three In One Ministries
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <?php endif; ?>

    <?php include './footer.php'; ?>

</body>
</html>
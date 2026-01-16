<?php 
require_once './config.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pastor = null;

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM pastors WHERE id = ?");
    $stmt->execute([$id]);
    $pastor = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$pastor) {
    header('Location: pastorat.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pastor['name']) ?> - Pastorat TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50">

    <?php include_once './assets/navbar.php'; ?>

    <section class="pt-40 pb-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16 items-start">
                
                <div class="lg:w-1/3 w-full">
                    <div class="sticky top-32">
                        <div class="rounded-[3.5rem] overflow-hidden shadow-2xl mb-8 aspect-[3/4]">
                            <img src="<?= displayBlob($pastor['photo']) ?>" class="w-full h-full object-cover">
                        </div>
                        
                        <div class="flex justify-center gap-4">
                            <?php if($pastor['facebook_url']): ?>
                                <a href="<?= $pastor['facebook_url'] ?>" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-churchDark hover:bg-churchOrange hover:text-white transition shadow-md">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            <?php endif; ?>
                            <?php if($pastor['twitter_url']): ?>
                                <a href="<?= $pastor['twitter_url'] ?>" class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-churchDark hover:bg-churchOrange hover:text-white transition shadow-md">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="lg:w-2/3 w-full">
                    <a href="pastorat.php" class="text-churchOrange text-[10px] font-black uppercase tracking-widest mb-6 inline-block hover:opacity-70">
                        <i class="fas fa-long-arrow-alt-left mr-2"></i> Retour à l'équipe
                    </a>
                    
                    <span class="block text-churchOrange font-black uppercase tracking-[0.3em] text-xs mb-2 italic">
                        <?= htmlspecialchars($pastor['role']) ?>
                    </span>
                    <h1 class="text-5xl md:text-7xl font-black text-churchDark uppercase italic tracking-tighter mb-8 leading-none">
                        <?= htmlspecialchars($pastor['name']) ?>
                    </h1>

                    <div class="prose prose-xl text-gray-600 italic leading-relaxed space-y-6">
                        <?= nl2br(htmlspecialchars($pastor['bio'])) ?>
                    </div>

                    <div class="mt-16 p-10 bg-churchDark rounded-[3rem] text-white relative overflow-hidden">
                        <i class="fas fa-quote-right absolute -bottom-4 -right-4 text-9xl text-white/5"></i>
                        <h4 class="text-churchOrange font-black uppercase italic mb-4">Message à la communauté</h4>
                        <p class="text-xl italic font-medium leading-relaxed relative z-10">
                            "Servir le Seigneur au sein de Three In One Ministries est une grâce infinie. Mon fardeau est de voir chaque âme s'épanouir dans la saine doctrine."
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>

</body>
</html>
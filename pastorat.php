<?php 
require_once './config.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM pastors ORDER BY id ASC");
    $pastors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $pastors = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre Pastorat - Three In One Ministries</title>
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
<body class="bg-white text-gray-800">

    <?php include_once './assets/navbar.php'; ?>

    <section class="relative pt-32 pb-20 bg-churchDark text-center">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <h1 class="text-5xl md:text-7xl font-black text-white uppercase italic tracking-tighter mb-4">
                Nos <span class="text-churchOrange">Bergers</span>
            </h1>
            <p class="text-gray-400 text-xl font-medium max-w-2xl mx-auto uppercase tracking-widest italic">
                Une équipe dédiée à la transformation des vies par l'Évangile.
            </p>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-16">
                
                <?php foreach($pastors as $pastor): ?>
                    <div class="group flex flex-col items-center text-center">
                        <div class="relative w-64 h-64 md:w-80 md:h-80 mb-8">
                            <div class="absolute inset-0 bg-churchOrange rounded-[3rem] rotate-6 group-hover:rotate-12 transition duration-500"></div>
                            <div class="relative w-full h-full overflow-hidden rounded-[3rem] shadow-2xl bg-gray-200">
                                <img src="<?= displayBlob($pastor['photo']) ?>" 
                                     class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-700">
                            </div>
                        </div>
                        
                        <div class="space-y-3 mb-6">
                            <span class="text-churchOrange font-black uppercase tracking-widest text-[10px]"><?= htmlspecialchars($pastor['role']) ?></span>
                            <h4 class="text-3xl font-black uppercase italic text-churchDark"><?= htmlspecialchars($pastor['name']) ?></h4>
                        </div>

                        <a href="pastor_detail.php?id=<?= $pastor['id'] ?>" class="inline-flex items-center gap-3 bg-churchDark text-white px-8 py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-churchOrange transition duration-500 shadow-xl group/btn">
                            Découvrir le parcours
                            <i class="fas fa-arrow-right group-hover/btn:translate-x-2 transition"></i>
                        </a>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>

</body>
</html>
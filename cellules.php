<?php 
require_once './config.php'; 

// Récupération de toutes les cellules de prière depuis la base de données
try {
    $stmt = $pdo->query("SELECT * FROM cells ORDER BY name ASC");
    $cellules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $cellules = [];
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Cellules - Three In One Ministries</title>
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

    <section class="relative pt-32 pb-20 bg-churchDark overflow-hidden text-center">
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <h1 class="text-5xl md:text-7xl font-black text-white uppercase italic tracking-tighter mb-4">
                Nos <span class="text-churchOrange">Cellules</span>
            </h1>
            <p class="text-gray-400 text-xl font-medium max-w-2xl mx-auto uppercase tracking-widest italic">
                L'église plus proche de chez vous pour la prière et la communion.
            </p>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php if(empty($cellules)): ?>
                    <div class="col-span-full py-20 text-center border-2 border-dashed border-gray-200 rounded-[3rem]">
                        <i class="fas fa-house-chimney-user text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-400 font-bold uppercase italic text-sm">Aucune cellule n'est répertoriée pour le moment.</p>
                    </div>
                <?php else: foreach($cellules as $cell): ?>
                    
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border-l-8 border-churchOrange hover:scale-105 transition duration-500 group">
                        <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-churchOrange mb-8 text-2xl group-hover:bg-churchOrange group-hover:text-white transition duration-500">
                            <i class="fas fa-home"></i>
                        </div>
                        
                        <h4 class="text-2xl font-black uppercase italic text-churchDark mb-2">
                            <?= htmlspecialchars($cell['name']) ?>
                        </h4>
                        
                        <div class="space-y-4 mt-6">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-map-marker-alt text-churchOrange mt-1"></i>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Adresse & Quartier</p>
                                    <p class="text-sm italic font-bold text-gray-600">
                                        <?= htmlspecialchars($cell['address']) ?>, <?= htmlspecialchars($cell['neighborhood']) ?>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="fas fa-clock text-churchOrange mt-1"></i>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Jour & Heure</p>
                                    <p class="text-sm italic font-bold text-gray-600">
                                        Chaque <?= htmlspecialchars($cell['meeting_day']) ?> à <?= ($cell['meeting_time']) ?>h
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i class="fas fa-user-tie text-churchOrange mt-1"></i>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Responsable</p>
                                    <p class="text-sm italic font-bold text-gray-600">
                                        <?= htmlspecialchars($cell['leader'] ?? 'Non assigné') ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <?php if(!empty($cell['leader_phone'])): ?>
                            <a href="tel:<?= $cell['leader_phone'] ?>" class="mt-8 inline-flex items-center gap-2 text-xs font-black text-churchOrange uppercase border-b-2 border-churchOrange pb-1 hover:text-churchDark hover:border-churchDark transition">
                                <i class="fas fa-phone-alt"></i> Contacter le responsable
                            </a>
                        <?php endif; ?>
                    </div>

                <?php endforeach; endif; ?>

            </div>
        </div>
    </section>

    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-bold mb-8">Contactez-nous</h2>
                <form class="space-y-4">
                    <input type="text" placeholder="Nom Complet" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange">
                    <input type="email" placeholder="Email" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange">
                    <textarea placeholder="Votre message" rows="5" class="w-full p-4 bg-gray-100 rounded-lg focus:outline-churchOrange"></textarea>
                    <button class="bg-churchDark text-white w-full py-4 rounded-lg font-bold hover:bg-black transition">ENVOYER</button>
                </form>
            </div>
            <div class="space-y-8">
                <h2 class="text-4xl font-bold mb-8">Localisation</h2>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange italic"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Siège Social</h4>
                        <p class="text-gray-600">123 Avenue de la Foi, Ville, Pays</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-phone"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Téléphone</h4>
                        <p class="text-gray-600">+243 000 000 000</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="bg-orange-100 p-4 rounded-full text-churchOrange"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4 class="font-bold text-xl">Email</h4>
                        <p class="text-gray-600">contact@threeinone.org</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include_once './footer.php'; ?>

</body>
</html>
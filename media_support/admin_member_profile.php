<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id']) || !isset($_GET['id'])) {
    header("Location: admin_auth.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch();

if (!$user) { echo "Membre introuvable"; exit; }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Membre - <?= htmlspecialchars($user['full_name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' },
                    animation: { 'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite' }
                }
            }
        }
    </script>
    <style>
        .profile-pattern {
            background-color: #f8f9fa;
            background-image:  radial-gradient(#FF8C00 0.5px, transparent 0.5px), radial-gradient(#FF8C00 0.5px, #f8f9fa 0.5px);
            background-size: 20px 20px;
            background-position: 0 0,10px 10px;
            opacity: 0.4;
        }
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="fixed inset-0 profile-pattern -z-10"></div>

    <main class="max-w-4xl mx-auto py-12 px-4">
        <div class="mb-8 flex justify-between items-center">
            <a href="admin_auth.php" class="group flex items-center gap-3 text-churchDark font-black uppercase italic text-sm">
                <span class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md group-hover:bg-churchOrange group-hover:text-white transition">
                    <i class="fas fa-chevron-left"></i>
                </span>
                Retour au registre
            </a>
            <span class="text-[10px] font-black uppercase text-gray-400 tracking-[0.2em]">Dossier N° <?= str_pad($user['id'], 5, '0', STR_PAD_LEFT) ?></span>
        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-white">
            
            <div class="bg-churchDark p-10 text-white relative">
                <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                    <div class="w-32 h-32 bg-white/10 backdrop-blur-md rounded-[2.5rem] flex items-center justify-center text-5xl font-black text-churchOrange border border-white/20 shadow-2xl">
                        <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                    </div>
                    
                    <div class="text-center md:text-left">
                        <div class="inline-block px-4 py-1 bg-churchOrange text-[10px] font-black uppercase italic rounded-full mb-3">
                            Fiche d'engagement validée
                        </div>
                        <h1 class="text-4xl font-black uppercase italic leading-none"><?= htmlspecialchars($user['full_name']) ?></h1>
                        <p class="text-gray-400 mt-2 font-bold uppercase text-xs tracking-widest italic">
                            Inscrit le <?= date('d F Y', strtotime($user['created_at'])) ?>
                        </p>
                    </div>
                </div>
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <i class="fas fa-church text-8xl"></i>
                </div>
            </div>

            <div class="p-10 grid md:grid-cols-2 gap-12">
                
                <div class="space-y-8">
                    <div>
                        <h3 class="text-[10px] font-black uppercase text-churchOrange mb-4 tracking-widest border-b border-gray-100 pb-2">Identité & Contact</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <i class="fas fa-birthday-cake text-gray-300 w-5"></i>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">Né(e) le</p>
                                    <p class="font-bold"><?= !empty($user['birth_date']) ? date('d/m/Y', strtotime($user['birth_date'])) : 'Non renseignée' ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <i class="fas fa-phone text-gray-300 w-5"></i>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">Téléphone</p>
                                    <p class="font-bold"><?= htmlspecialchars($user['phone']) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <i class="fas fa-envelope text-gray-300 w-5"></i>
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase font-bold">Email</p>
                                    <p class="font-bold"><?= htmlspecialchars($user['email']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-[10px] font-black uppercase text-churchOrange mb-4 tracking-widest border-b border-gray-100 pb-2">Localisation</h3>
                        <div class="bg-gray-50 p-6 rounded-[2rem] border border-gray-100 italic">
                            <p class="text-churchDark font-bold"><?= htmlspecialchars($user['city'] ?? 'Ville non précisée') ?></p>
                            <p class="text-gray-500 text-sm mt-1"><?= htmlspecialchars($user['address'] ?? 'Adresse non précisée') ?></p>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <div>
                        <h3 class="text-[10px] font-black uppercase text-churchOrange mb-4 tracking-widest border-b border-gray-100 pb-2">Statut Spirituel</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-churchDark rounded-2xl text-white">
                                <p class="text-[9px] font-black uppercase text-gray-500">Département</p>
                                <p class="font-black italic text-churchOrange uppercase"><?= htmlspecialchars($user['department']) ?></p>
                            </div>
                            <div class="p-4 bg-gray-100 rounded-2xl">
                                <p class="text-[9px] font-black uppercase text-gray-400">Baptisé(e)</p>
                                <p class="font-black italic text-churchDark uppercase"><?= $user['baptized'] ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 border-2 border-dashed border-gray-200 rounded-[2rem] relative">
                        <span class="absolute -top-3 left-6 bg-white px-3 text-[9px] font-black uppercase text-gray-400">Notes Administrateur</span>
                        <p class="text-xs text-gray-400 italic">Aucune note particulière pour ce membre. Les informations ont été soumises via le portail digital TIOM.</p>
                    </div>

                    <div class="pt-6 flex items-center justify-between">
                        <img src="logo.png" class="h-8 grayscale opacity-30">
                        <div class="text-right">
                            <p class="text-[8px] font-black uppercase text-gray-300 tracking-widest">Powered By</p>
                            <p class="text-[9px] font-black uppercase text-churchDark italic">Ministère TIOM Tech</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="loader" class="fixed inset-0 bg-white z-[100] flex items-center justify-center transition-opacity duration-700">
        <div class="text-center">
            <div class="w-16 h-1 bg-gray-100 mb-4 overflow-hidden">
                <div class="w-full h-full bg-churchOrange origin-left animate-pulse-slow"></div>
            </div>
            <p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-400 italic animate-pulse">Chargement du profil...</p>
        </div>
    </div>

    <script>
        // Simulation de Lazy Loading du profil
        window.addEventListener('load', () => {
            setTimeout(() => {
                const loader = document.getElementById('loader');
                loader.style.opacity = '0';
                setTimeout(() => loader.style.display = 'none', 700);
            }, 800);
        });
    </script>
</body>
</html>
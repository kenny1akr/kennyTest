<?php
session_start();
require_once '../config.php';

// Statistiques rapides du mois en cours (BIF)
$month = date('m');
$year = date('Y');

$in = $pdo->prepare("SELECT SUM(amount_bif) FROM finance_income WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
$in->execute([$month, $year]);
$total_in = $in->fetchColumn() ?? 0;

$out = $pdo->prepare("SELECT SUM(amount_bif) FROM finance_expenses WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
$out->execute([$month, $year]);
$total_out = $out->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Secrétariat - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' }
                }
            }
        }
    </script>
    <style>
        .hover-card:hover { transform: translateY(-5px); transition: all 0.3s ease; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-gray-50 flex">
 

    <main class="flex-1 p-8 h-screen overflow-y-auto no-scrollbar">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black uppercase italic text-churchDark">Espace <span class="text-churchOrange">Secrétariat</span></h1>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Gestion des finances et des engagements</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-[10px] font-black uppercase text-gray-400">Période</p>
                    <p class="text-xs font-bold italic"><?= date('F Y') ?></p>
                </div>
                <div class="w-10 h-10 bg-churchOrange rounded-full flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border-l-4 border-green-500">
                <p class="text-[9px] font-black uppercase text-gray-400">Total Entrées (Mois)</p>
                <h2 class="text-2xl font-black text-churchDark"><?= number_format($total_in, 0, ',', ' ') ?> <span class="text-xs">BIF</span></h2>
            </div>
            <div class="bg-white p-6 rounded-[2rem] shadow-sm border-l-4 border-red-500">
                <p class="text-[9px] font-black uppercase text-gray-400">Total Sorties (Mois)</p>
                <h2 class="text-2xl font-black text-churchDark"><?= number_format($total_out, 0, ',', ' ') ?> <span class="text-xs">BIF</span></h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <a href="admin_donation.php" class="hover-card bg-white p-8 rounded-[2.5rem] shadow-md border border-gray-100 flex flex-col items-center text-center group">
                <div class="w-16 h-16 bg-orange-50 text-churchOrange rounded-2xl flex items-center justify-center text-2xl mb-4 group-hover:bg-churchOrange group-hover:text-white transition-colors">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h3 class="font-black uppercase italic text-churchDark">Donations & Promesses</h3>
                <p class="text-[10px] text-gray-400 mt-2 italic">Gérer les dons en ligne et le suivi des promesses</p>
            </a>

            <a href="manage_offrandes.php" class="hover-card bg-white p-8 rounded-[2.5rem] shadow-md border border-gray-100 flex flex-col items-center text-center group">
                <div class="w-16 h-16 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-2xl mb-4 group-hover:bg-green-500 group-hover:text-white transition-colors">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3 class="font-black uppercase italic text-churchDark">Entrées / Offrandes</h3>
                <p class="text-[10px] text-gray-400 mt-2 italic">Enregistrer les quêtes et offrandes physiques</p>
            </a>

            <a href="finance_expenses.php" class="hover-card bg-white p-8 rounded-[2.5rem] shadow-md border border-gray-100 flex flex-col items-center text-center group">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mb-4 group-hover:bg-red-500 group-hover:text-white transition-colors">
                    <i class="fas fa-minus-circle"></i>
                </div>
                <h3 class="font-black uppercase italic text-churchDark">Sorties / Dépenses</h3>
                <p class="text-[10px] text-gray-400 mt-2 italic">Gérer les factures et frais de fonctionnement</p>
            </a>

            <button onclick="restrictedAccess()" class="hover-card bg-white p-8 rounded-[2.5rem] shadow-md border border-gray-100 flex flex-col items-center text-center group relative">
                <div class="absolute top-4 right-4 text-gray-300 text-[10px]">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-2xl flex items-center justify-center text-2xl mb-4 italic">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3 class="font-black uppercase italic text-churchDark">Dîmes</h3>
                <p class="text-[10px] text-gray-400 mt-2 italic">Accès confidentiel réservé au Pasteur</p>
            </button>

            <a href="finance_reports.php" class="hover-card bg-white p-8 rounded-[2.5rem] shadow-md border border-gray-100 flex flex-col items-center text-center group lg:col-span-2 lg:flex-row lg:text-left lg:px-12">
                <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mb-4 lg:mb-0 lg:mr-8">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <div>
                    <h3 class="font-black uppercase italic text-churchDark text-lg">Analyses & Bilans</h3>
                    <p class="text-[10px] text-gray-400 mt-1 uppercase font-bold tracking-widest">Générer les rapports financiers mensuels</p>
                </div>
            </a>

        </div>
    </main>

    <script>
        function restrictedAccess() {
            Swal.fire({
                icon: 'info',
                title: '<span class="uppercase italic font-black">Accès Pasteur</span>',
                text: "La gestion des dîmes est confidentielle et accessible uniquement via le compte pastoral.",
                confirmButtonColor: '#FF8C00'
            });
        }
    </script>
</body>
</html>
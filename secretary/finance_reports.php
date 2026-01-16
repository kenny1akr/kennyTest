<?php
session_start();
require_once '../config.php';

// Protection : On vérifie si l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Récupération des filtres (Mois et Année)
$selected_month = $_GET['month'] ?? date('m');
$selected_year = $_GET['year'] ?? date('Y');

$months = [
    '01' => 'Janvier', '02' => 'Février', '03' => 'Mars', '04' => 'Avril',
    '05' => 'Mai', '06' => 'Juin', '07' => 'Juillet', '08' => 'Août',
    '09' => 'Septembre', '10' => 'Octobre', '11' => 'Novembre', '12' => 'Décembre'
];

// 1. Total Revenus (Entrées)
$stmt_in = $pdo->prepare("SELECT SUM(amount_bif) FROM finance_income WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
$stmt_in->execute([$selected_month, $selected_year]);
$total_income = $stmt_in->fetchColumn() ?? 0;

// 2. Total Dépenses (Sorties)
$stmt_out = $pdo->prepare("SELECT SUM(amount_bif) FROM finance_expenses WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?");
$stmt_out->execute([$selected_month, $selected_year]);
$total_expense = $stmt_out->fetchColumn() ?? 0;

// 3. Calcul du Solde
$balance = $total_income - $total_expense;

// 4. Détails par Catégorie pour le graphique
$stmt_cat = $pdo->prepare("SELECT category, SUM(amount_bif) as total FROM finance_income WHERE MONTH(created_at) = ? AND YEAR(created_at) = ? GROUP BY category");
$stmt_cat->execute([$selected_month, $selected_year]);
$categories = $stmt_cat->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilan Financier - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        @media print {
            .no-print { display: none; }
            body { background: white; p: 0; }
            .print-card { border: 1px solid #eee; box-shadow: none; }
        }
    </style>
</head>
<body class="bg-[#f8f9fa] min-h-screen pb-20">

    <nav class="bg-white border-b p-4 sticky top-0 z-50 no-print">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="secretary_home.php" class="text-churchDark font-black text-xs uppercase flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Dashboard
            </a>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-churchOrange hover:text-white transition">
                    <i class="fas fa-print"></i>
                </button>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto mt-6 md:mt-10 px-4">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-6">
            <div>
                <h1 class="text-3xl md:text-4xl font-black uppercase italic text-churchDark">Rapport <span class="text-churchOrange">Financier</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">Analyse de la période : <?= $months[$selected_month] ?> <?= $selected_year ?></p>
            </div>

            <form method="GET" class="w-full md:w-auto flex flex-wrap gap-2 no-print">
                <select name="month" class="flex-1 md:flex-none bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs font-bold outline-none focus:ring-2 focus:ring-churchOrange">
                    <?php foreach($months as $num => $name): ?>
                        <option value="<?= $num ?>" <?= $num == $selected_month ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="year" class="flex-1 md:flex-none bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs font-bold outline-none focus:ring-2 focus:ring-churchOrange">
                    <option value="2025" <?= $selected_year == '2025' ? 'selected' : '' ?>>2025</option>
                    <option value="2026" <?= $selected_year == '2026' ? 'selected' : '' ?>>2026</option>
                </select>
                <button type="submit" class="w-full md:w-auto bg-churchDark text-white px-6 py-3 rounded-xl font-black uppercase italic text-[10px]">Actualiser</button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border-t-8 border-green-500 print-card">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Collecté</p>
                    <div class="w-8 h-8 bg-green-50 text-green-500 rounded-full flex items-center justify-center text-xs"><i class="fas fa-plus"></i></div>
                </div>
                <h3 class="text-3xl font-black italic text-churchDark"><?= number_format($total_income, 0, ',', ' ') ?> <span class="text-sm font-medium">BIF</span></h3>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border-t-8 border-red-500 print-card">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Dépensé</p>
                    <div class="w-8 h-8 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-xs"><i class="fas fa-minus"></i></div>
                </div>
                <h3 class="text-3xl font-black italic text-churchDark"><?= number_format($total_expense, 0, ',', ' ') ?> <span class="text-sm font-medium">BIF</span></h3>
            </div>

            <div class="bg-churchDark p-8 rounded-[2.5rem] shadow-2xl border-t-8 border-churchOrange sm:col-span-2 lg:col-span-1 print-card">
                <div class="flex justify-between items-start mb-4">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest">Balance Nette</p>
                    <div class="w-8 h-8 bg-white/10 text-churchOrange rounded-full flex items-center justify-center text-xs"><i class="fas fa-scale-balanced"></i></div>
                </div>
                <h3 class="text-3xl font-black italic text-white"><?= number_format($balance, 0, ',', ' ') ?> <span class="text-sm font-medium text-churchOrange">BIF</span></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <div class="bg-white p-8 md:p-10 rounded-[3rem] shadow-sm border border-gray-100">
                <h4 class="font-black uppercase italic text-churchDark mb-8 flex items-center gap-3">
                    <i class="fas fa-pie-chart text-churchOrange"></i> Répartition des entrées
                </h4>
                
                <div class="space-y-6">
                    <?php if(empty($categories)): ?>
                        <p class="text-gray-400 text-xs italic text-center py-10">Aucune donnée pour cette période.</p>
                    <?php else: foreach($categories as $cat): 
                        $percentage = ($total_income > 0) ? ($cat['total'] / $total_income) * 100 : 0;
                    ?>
                        <div class="space-y-2">
                            <div class="flex justify-between items-end">
                                <span class="text-[10px] font-black uppercase text-gray-600 tracking-tighter"><?= htmlspecialchars($cat['category']) ?></span>
                                <span class="text-xs font-black italic"><?= number_format($cat['total'], 0, ',', ' ') ?> BIF</span>
                            </div>
                            <div class="w-full bg-gray-50 h-3 rounded-full overflow-hidden">
                                <div class="bg-churchOrange h-full transition-all duration-1000 ease-out" style="width: <?= $percentage ?>%"></div>
                            </div>
                            <p class="text-[9px] text-gray-400 text-right"><?= round($percentage, 1) ?>% du total</p>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[3rem] shadow-sm border border-dashed border-gray-200 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-orange-50 rounded-full flex items-center justify-center text-churchOrange mb-6">
                    <i class="fas fa-shield-halved text-3xl"></i>
                </div>
                <h4 class="font-black uppercase italic text-sm">Certification des comptes</h4>
                <p class="text-xs text-gray-400 mt-3 mb-8 leading-relaxed px-6">Ce rapport est généré automatiquement par le système TIOM Finance. Les montants affichés correspondent aux écritures validées en base de données par le secrétariat.</p>
                
                <div class="flex gap-4 w-full">
                    <button onclick="window.print()" class="flex-1 bg-churchDark text-white py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition shadow-lg">
                        Exporter PDF
                    </button>
                </div>
            </div>

        </div>

        <div class="hidden print:block mt-20 grid grid-cols-2 gap-20">
            <div class="text-center border-t border-gray-300 pt-4">
                <p class="font-black uppercase text-[10px]">Le Secrétaire</p>
            </div>
            <div class="text-center border-t border-gray-300 pt-4">
                <p class="font-black uppercase text-[10px]">Le Pasteur Titulaire</p>
            </div>
        </div>

    </main>

    <footer class="mt-20 text-center no-print">
        <p class="text-[9px] font-black uppercase text-gray-300 tracking-[0.3em]">Système de Gestion Financière TIOM • © <?= date('Y') ?></p>
    </footer>

</body>
</html>
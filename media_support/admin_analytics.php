<?php
session_start();
require_once '../config.php';

// Protection admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// 1. GESTION DES FILTRES (Période)
$filter = isset($_GET['period']) ? $_GET['period'] : '7days';
$date_condition = "visit_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)"; // Par défaut

if ($filter == 'today') {
    $date_condition = "visit_date = CURDATE()";
} elseif ($filter == 'month') {
    $date_condition = "visit_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)";
}

// 2. RÉCUPÉRATION DES DONNÉES POUR LES GRAPHIQUES
// Évolution des visites
$chart_query = $pdo->query("SELECT visit_date, COUNT(*) as total FROM site_visits WHERE $date_condition GROUP BY visit_date ORDER BY visit_date ASC");
$dates = [];
$counts = [];
foreach($chart_query as $row) {
    $dates[] = date('d M', strtotime($row['visit_date']));
    $counts[] = $row['total'];
}

// Répartition par appareil
$device_data = $pdo->query("SELECT device_type, COUNT(*) as total FROM site_visits WHERE $date_condition GROUP BY device_type")->fetchAll(PDO::FETCH_ASSOC);

// Dernières visites (Tableau)
$latest_visits = $pdo->query("SELECT * FROM site_visits ORDER BY created_at DESC LIMIT 15")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Analytics Pro - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 flex">



    <main class="flex-1 p-8 h-screen overflow-y-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-black uppercase italic text-churchDark">Rapports <span class="text-churchOrange text-outline">Audience</span></h1>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Analyse du trafic en temps réel</p>
            </div>
            
            <div class="flex bg-white p-1 rounded-2xl shadow-sm border border-gray-100">
                <a href="?period=today" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase transition <?= $filter == 'today' ? 'bg-churchOrange text-white' : 'text-gray-400 hover:text-churchDark' ?>">Aujourd'hui</a>
                <a href="?period=7days" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase transition <?= $filter == '7days' ? 'bg-churchOrange text-white' : 'text-gray-400 hover:text-churchDark' ?>">7 Jours</a>
                <a href="?period=month" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase transition <?= $filter == 'month' ? 'bg-churchOrange text-white' : 'text-gray-400 hover:text-churchDark' ?>">30 Jours</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="text-xs font-black uppercase text-gray-400 mb-6 italic">Évolution des visites</h3>
                <canvas id="lineChart" height="120"></canvas>
            </div>

            
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="text-xs font-black uppercase text-gray-400 mb-6 italic">Types d'appareils</h3>
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>

        <div class="bg-churchDark rounded-[2.5rem] p-8 shadow-2xl text-white">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-black uppercase italic tracking-widest text-sm">Derniers visiteurs <span class="text-churchOrange">Connectés</span></h3>
                <span class="text-[9px] bg-white/10 px-3 py-1 rounded-full uppercase font-bold">Live IP Tracker</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-500 uppercase font-black border-b border-white/5">
                            <th class="pb-4">Adresse IP</th>
                            <th class="pb-4">Appareil</th>
                            <th class="pb-4">Date & Heure</th>
                            <th class="pb-4 text-right">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach($latest_visits as $v): ?>
                        <tr class="hover:bg-white/5 transition">
                            <td class="py-4 font-mono text-churchOrange"><?= $v['ip_address'] ?></td>
                            <td class="py-4 italic"><?= $v['device_type'] ?></td>
                            <td class="py-4 text-gray-400"><?= date('d/m/Y H:i', strtotime($v['created_at'])) ?></td>
                            <td class="py-4 text-right">
                                <span class="px-2 py-1 bg-green-500/20 text-green-500 rounded text-[8px] font-bold uppercase tracking-tighter">Enregistré</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // --- GRAPHIQUE LINÉAIRE (Visites) ---
        const ctxLine = document.getElementById('lineChart').getContext('2d');
        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: <?= json_encode($dates) ?>,
                datasets: [{
                    label: 'Visites',
                    data: <?= json_encode($counts) ?>,
                    borderColor: '#FF8C00',
                    backgroundColor: 'rgba(255, 140, 0, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#FF8C00',
                    pointRadius: 5
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });

        // --- GRAPHIQUE DOUGHNUT (Appareils) ---
        const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($device_data, 'device_type')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($device_data, 'total')) ?>,
                    backgroundColor: ['#FF8C00', '#1a1a1a', '#4B5563'],
                    borderWidth: 0,
                    hoverOffset: 20
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: { position: 'bottom', labels: { font: { weight: 'bold', size: 10 } } }
                }
            }
        });
    </script>
</body>
</html>
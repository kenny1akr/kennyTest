<?php
session_start();
require_once '../config.php';

// 1. Paramètres de filtrage (par défaut : année en cours)
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$selected_type = isset($_GET['type']) ? $_GET['type'] : 'Tous';

// 2. Traitement de la validation d'un don
if (isset($_GET['action']) && $_GET['action'] == 'valider' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE donations SET status = 'paye' WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: admin_donation.php?success=1&year=$selected_year&type=$selected_type");
    exit;
}

// 3. Construction de la requête avec filtres pour les DONATIONS
$query_don = "SELECT * FROM donations WHERE YEAR(created_at) = :year";
if ($selected_type != 'Tous') {
    $query_don .= " AND donation_type = :type";
}
$query_don .= " ORDER BY created_at DESC";

$stmt_don = $pdo->prepare($query_don);
$params_don = [':year' => $selected_year];
if ($selected_type != 'Tous') $params_don[':type'] = $selected_type;
$stmt_don->execute($params_don);
$donations = $stmt_don->fetchAll();

// 4. Requête pour les PROMESSES (Uniquement celles de l'année sélectionnée)
$stmt_prom = $pdo->prepare("SELECT * FROM donation_promises WHERE YEAR(promise_date) = ? ORDER BY promise_date ASC");
$stmt_prom->execute([$selected_year]);
$promises = $stmt_prom->fetchAll();

// 5. Récupération des types de dons existants pour le filtre
$types = $pdo->query("SELECT DISTINCT donation_type FROM donations")->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Dons - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 flex">
 

    <main class="flex-1 p-8 h-screen overflow-y-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-6">
            <div>
                <h1 class="text-3xl font-black uppercase italic text-churchDark">Suivi des <span class="text-churchOrange">Donations</span></h1>
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Archive de l'année <?= $selected_year ?></p>
            </div>

            <form method="GET" class="flex flex-wrap gap-4 bg-white p-4 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex flex-col">
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-2 mb-1">Année</label>
                    <select name="year" onchange="this.form.submit()" class="bg-gray-50 border-none rounded-xl text-xs font-bold p-2 outline-none">
                        <?php for($i = date('Y'); $i >= 2023; $i--): ?>
                            <option value="<?= $i ?>" <?= $selected_year == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="flex flex-col">
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-2 mb-1">Type de don</label>
                    <select name="type" onchange="this.form.submit()" class="bg-gray-50 border-none rounded-xl text-xs font-bold p-2 outline-none">
                        <option value="Tous">Tous les types</option>
                        <?php foreach($types as $t): ?>
                            <option value="<?= $t ?>" <?= $selected_type == $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <a href="admin_donation.php" class="self-end p-2 bg-gray-100 text-gray-400 rounded-xl hover:bg-churchOrange hover:text-white transition">
                    <i class="fas fa-undo-alt"></i>
                </a>
            </form>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden mb-12">
            <div class="p-6 bg-gray-50/50 border-b flex justify-between items-center">
                <h3 class="font-black uppercase italic text-sm text-churchDark tracking-tighter">Donations de <?= $selected_year ?> (<?= count($donations) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] uppercase font-black text-gray-400 border-b">
                            <th class="px-8 py-4">Date</th>
                            <th class="px-8 py-4">Donateur</th>
                            <th class="px-6 py-4">Montant</th>
                            <th class="px-6 py-4">Nature</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(empty($donations)): ?>
                            <tr><td colspan="6" class="p-10 text-center text-gray-400 italic text-sm">Aucune donation trouvée pour ce triage.</td></tr>
                        <?php endif; ?>
                        <?php foreach($donations as $don): ?>
                        <tr class="hover:bg-gray-50/40 transition">
                            <td class="px-8 py-4 text-[10px] font-bold text-gray-400"><?= date('d M Y', strtotime($don['created_at'])) ?></td>
                            <td class="px-8 py-4">
                                <p class="font-bold text-churchDark text-sm italic"><?= htmlspecialchars($don['full_name']) ?></p>
                                <p class="text-[10px] text-gray-400"><?= htmlspecialchars($don['phone']) ?></p>
                            </td>
                            <td class="px-6 py-4 font-black text-churchDark"><?= number_format($don['amount'], 0, ',', ' ') ?> <span class="text-[10px] text-churchOrange">BIF</span></td>
                            <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 rounded-full text-[9px] font-black uppercase"><?= $don['donation_type'] ?></span></td>
                            <td class="px-6 py-4">
                                <?php if($don['status'] == 'en_attente'): ?>
                                    <span class="text-orange-500 font-black text-[9px] uppercase italic">● En attente</span>
                                <?php else: ?>
                                    <span class="text-green-500 font-black text-[9px] uppercase italic">✓ Payé</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <?php if($don['status'] == 'en_attente'): ?>
                                    <button onclick="confirmVal(<?= $don['id'] ?>)" class="text-[9px] font-black uppercase bg-churchDark text-white px-4 py-2 rounded-xl hover:bg-churchOrange transition shadow-lg shadow-gray-200">Valider</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-churchDark rounded-[3rem] p-10 shadow-2xl text-white">
            <h3 class="text-xl font-black uppercase italic mb-8 flex items-center gap-4">
                <i class="fas fa-calendar-check text-churchOrange"></i> Promesses de <?= $selected_year ?>
            </h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($promises as $p): ?>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl hover:border-churchOrange/50 transition">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[9px] font-black uppercase text-churchOrange bg-churchOrange/10 px-2 py-1 rounded-md italic">Engagement</span>
                        <span class="text-[10px] text-gray-500 italic"><?= date('d/m/Y', strtotime($p['promise_date'])) ?></span>
                    </div>
                    <h4 class="font-bold italic text-white uppercase text-sm"><?= htmlspecialchars($p['full_name']) ?></h4>
                    <p class="text-2xl font-black mt-2"><?= number_format($p['amount'], 0, ',', ' ') ?> <span class="text-xs text-gray-400">BIF</span></p>
                    <div class="mt-6 flex justify-between items-center border-t border-white/5 pt-4">
                        <span class="text-[9px] font-bold text-gray-500 uppercase"><?= htmlspecialchars($p['donation_type']) ?></span>
                        <a href="tel:<?= $p['phone'] ?>" class="w-8 h-8 rounded-full bg-churchOrange flex items-center justify-center text-white text-xs hover:scale-110 transition"><i class="fas fa-phone"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <script>
    function confirmVal(id) {
        Swal.fire({
            title: 'Confirmer le paiement',
            text: "Avez-vous vérifié le reçu sur le portail AfriPay ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1a1a1a',
            cancelButtonColor: '#FF8C00',
            confirmButtonText: 'Oui, Valider',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_donation.php?action=valider&id=${id}&year=<?= $selected_year ?>&type=<?= $selected_type ?>`;
            }
        });
    }
    </script>
</body>
</html>
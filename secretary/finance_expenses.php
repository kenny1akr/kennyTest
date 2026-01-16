<?php
session_start();
require_once '../config.php';

// Action d'ajout (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_expense') {
    header('Content-Type: application/json');
    $recorded_by = $_SESSION['admin_id'] ?? 1;
    try {
        $sql = "INSERT INTO finance_expenses (motif, category, beneficiary, amount_bif, payment_method, recorded_by) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['motif'], $_POST['category'], $_POST['beneficiary'], floatval($_POST['amount']), $_POST['method'], $recorded_by]);
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

$expenses = $pdo->query("SELECT * FROM finance_expenses ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dépenses TIOM - Liste Mobile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-100 min-h-screen pb-10">

    <div class="max-w-3xl mx-auto px-4 pt-8">
        <header class="flex justify-between items-center mb-8">
            <div>
                <a href="secretary_home.php" class="text-[10px] font-black uppercase text-gray-400"><i class="fas fa-arrow-left"></i> Retour</a>
                <h2 class="text-2xl font-black uppercase italic text-red-600">Sorties <span class="text-churchDark">Caisse</span></h2>
            </div>
            <button onclick="openModal()" class="bg-red-600 text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center hover:bg-churchDark transition">
                <i class="fas fa-plus"></i>
            </button>
        </header>

        <div class="space-y-4">
            <?php if(empty($expenses)): ?>
                <div class="text-center py-20 text-gray-400 italic">Aucune opération enregistrée.</div>
            <?php else: foreach($expenses as $exp): ?>
                <div class="bg-white p-5 rounded-[1.5rem] shadow-sm border-l-4 border-red-500 flex items-center justify-between group hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-xs shrink-0">
                            <i class="fas fa-minus"></i>
                        </div>
                        
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">
                                <?= date('d/m/Y', strtotime($exp['created_at'])) ?> • <?= htmlspecialchars($exp['category']) ?>
                            </p>
                            <h3 class="font-black text-churchDark uppercase italic text-sm"><?= htmlspecialchars($exp['motif']) ?></h3>
                            <p class="text-[10px] text-gray-500 italic">Bénéficiaire: <?= htmlspecialchars($exp['beneficiary']) ?></p>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="text-red-600 font-black text-sm">-<?= number_format($exp['amount_bif'], 0, ',', ' ') ?></p>
                        <p class="text-[8px] font-bold text-gray-300 uppercase"><?= $exp['payment_method'] ?></p>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div id="expenseModal" class="fixed inset-0 bg-churchDark/80 backdrop-blur-sm z-50 hidden flex items-end sm:items-center justify-center">
        <div class="bg-white w-full max-w-md rounded-t-[2rem] sm:rounded-[2.5rem] p-8 shadow-2xl animate-slide-up">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-black uppercase italic text-red-600">Nouvelle Sortie</h3>
                <button onclick="closeModal()" class="text-gray-400 text-xl">&times;</button>
            </div>
            <form id="expenseForm" class="space-y-4">
                <input type="hidden" name="action" value="add_expense">
                <input type="text" name="motif" placeholder="Motif de la dépense" required class="w-full bg-gray-50 border-none rounded-xl p-4 text-sm font-bold outline-none focus:ring-2 focus:ring-red-500">
                <div class="grid grid-cols-2 gap-4">
                    <select name="category" class="w-full bg-gray-50 border-none rounded-xl p-4 text-xs font-bold">
                        <option>Social</option><option>Loyer</option><option>Mission</option>
                    </select>
                    <select name="method" class="w-full bg-gray-50 border-none rounded-xl p-4 text-xs font-bold">
                        <option>Cash</option><option>Lumicash</option>
                    </select>
                </div>
                <input type="text" name="beneficiary" placeholder="Bénéficiaire" required class="w-full bg-gray-50 border-none rounded-xl p-4 text-sm font-bold outline-none focus:ring-2 focus:ring-red-500">
                <input type="number" name="amount" placeholder="Montant BIF" required class="w-full bg-gray-50 border-none rounded-xl p-4 text-xl font-black outline-none focus:ring-2 focus:ring-red-500">
                
                <button type="submit" class="w-full bg-churchDark text-white py-4 rounded-2xl font-black uppercase italic mt-4 hover:bg-red-600 transition">Confirmer la sortie</button>
            </form>
        </div>
    </div>

    <style>
        @keyframes slide-up {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .animate-slide-up { animation: slide-up 0.3s ease-out; }
    </style>

    <script>
        function openModal() { document.getElementById('expenseModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('expenseModal').classList.add('hidden'); }

        document.getElementById('expenseForm').addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({ title: 'Enregistrement...', didOpen: () => Swal.showLoading() });
            fetch('finance_expenses.php', { method: 'POST', body: new FormData(this) })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') location.reload();
                else Swal.fire('Erreur', data.message, 'error');
            });
        });
    </script>
</body>
</html>
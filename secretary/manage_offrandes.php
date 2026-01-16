<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    $type_culte = $_POST['type_culte'];
    $amounts = [
        'Ordinaire' => floatval($_POST['amount_1'] ?? 0),
        'Action de Grâce' => floatval($_POST['amount_2'] ?? 0),
        'Construction' => floatval($_POST['amount_3'] ?? 0)
    ];
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO finance_income (type_culte, category, amount_bif, recorded_by) VALUES (?, ?, ?, ?)");
        foreach ($amounts as $cat => $val) {
            if ($val > 0) $stmt->execute([$type_culte, $cat, $val, $_SESSION['admin_id'] ?? 1]);
        }
        $pdo->commit();
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saisie Offrandes - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }</script>
</head>
<body class="bg-gray-50 min-h-screen pb-10">
    <nav class="bg-white border-b p-4 sticky top-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="secretary_home.php" class="text-churchDark font-black text-[10px] md:text-xs uppercase flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> <span class="hidden sm:inline">Retour au</span> Panel
            </a>
            <h1 class="font-black italic uppercase text-sm md:text-xl text-churchOrange">Offrandes</h1>
            <div class="text-[9px] font-bold text-gray-300 uppercase hidden sm:block">TIOM Finance</div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto mt-4 md:mt-8 px-4">
        <div class="flex flex-col-reverse lg:grid lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2">
                <div class="bg-white p-6 md:p-10 rounded-[2rem] md:rounded-[3rem] shadow-xl border border-white">
                    <form id="offrandeForm" class="space-y-6">
                        <input type="hidden" name="ajax" value="1">
                        
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Type de Culte</label>
                            <select name="type_culte" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold text-churchDark outline-none focus:ring-2 focus:ring-churchOrange">
                                <option>Culte Dominical</option>
                                <option>Culte d'Enseignement</option>
                                <option>Veillée de Prière</option>
                            </select>
                        </div>

                        <div class="space-y-4 pt-2">
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-coins"></i></span>
                                <input type="number" name="amount_1" placeholder="Offrande Ordinaire (BIF)" class="amount-input w-full bg-gray-50 border-none rounded-2xl p-4 md:p-6 pl-12 font-black text-xl md:text-2xl outline-none focus:ring-2 focus:ring-churchOrange transition-all" required>
                            </div>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-crown"></i></span>
                                <input type="number" name="amount_2" placeholder="Action de Grâce" class="amount-input w-full bg-gray-50 border-none rounded-2xl p-4 md:p-6 pl-12 font-black text-xl md:text-2xl outline-none focus:ring-2 focus:ring-churchOrange transition-all">
                            </div>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"><i class="fas fa-building"></i></span>
                                <input type="number" name="amount_3" placeholder="Construction" class="amount-input w-full bg-gray-50 border-none rounded-2xl p-4 md:p-6 pl-12 font-black text-xl md:text-2xl outline-none focus:ring-2 focus:ring-churchOrange transition-all" >
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-churchDark text-white p-5 rounded-2xl font-black uppercase italic tracking-widest hover:bg-churchOrange transition-all shadow-lg flex items-center justify-center gap-3">
                            <span>Enregistrer</span> <i class="fas fa-check-circle text-lg"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:sticky lg:top-24 h-fit space-y-4">
                <div class="bg-churchDark text-white p-6 md:p-8 rounded-[2rem] md:rounded-[3rem] shadow-2xl relative overflow-hidden">
                    <p class="text-[10px] font-black uppercase text-gray-400 mb-1 italic">Total à percevoir</p>
                    <h2 class="text-3xl md:text-4xl font-black italic"><span id="totalDisplay">0</span> <span class="text-churchOrange">BIF</span></h2>
                    <i class="fas fa-wallet absolute -bottom-4 -right-4 text-6xl opacity-10 rotate-12"></i>
                </div>
                
                <div class="grid grid-cols-2 gap-2">
                    <a href="finance_reports.php" class="bg-white p-4 rounded-2xl text-center border border-gray-100 hover:border-churchOrange transition shadow-sm">
                        <i class="fas fa-chart-line text-churchOrange mb-1"></i>
                        <p class="text-[9px] font-black uppercase text-gray-500">Rapports</p>
                    </a>
                    <a href="finance_expenses.php" class="bg-white p-4 rounded-2xl text-center border border-gray-100 hover:border-red-500 transition shadow-sm">
                        <i class="fas fa-file-invoice-dollar text-red-500 mb-1"></i>
                        <p class="text-[9px] font-black uppercase text-gray-500">Dépenses</p>
                    </a>
                </div>
            </div>

        </div>
    </main>

    <script>
        const inputs = document.querySelectorAll('.amount-input');
        const totalDisplay = document.getElementById('totalDisplay');

        // JS pour calcul dynamique
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                let total = 0;
                inputs.forEach(i => total += parseFloat(i.value) || 0);
                totalDisplay.innerText = total.toLocaleString('fr-FR');
            });
        });

        // JS pour envoi AJAX
        document.getElementById('offrandeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({ 
                title: 'Enregistrement...', 
                allowOutsideClick: false, 
                didOpen: () => Swal.showLoading(),
                customClass: { popup: 'rounded-[2rem]' }
            });

            fetch('manage_offrandes.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success', 
                        title: 'Confirmé', 
                        text: 'Montants enregistrés en BIF',
                        confirmButtonColor: '#FF8C00',
                        customClass: { popup: 'rounded-[2rem]' }
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Erreur', data.message, 'error');
                }
            });
        });
    </script>
</body>
</html>
<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : "";

// --- LOGIQUE ENREGISTREMENT ---
if (isset($_POST['save_cellule'])) {
    $id = $_POST['cellule_id'];
    $name = $_POST['name'];
    $leader = $_POST['leader'];
    $address = $_POST['address'];
    $day = $_POST['meeting_day'];
    $time = $_POST['meeting_time'];
    $phone = $_POST['phone'];

    if (empty($id)) {
        // Insertion dans la table 'cells'
        $stmt = $pdo->prepare("INSERT INTO cells (name, leader, address, meeting_day, meeting_time, phone, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $leader, $address, $day, $time, $phone]);
    } else {
        // Mise à jour de la table 'cells'
        $stmt = $pdo->prepare("UPDATE cells SET name=?, leader=?, address=?, meeting_day=?, meeting_time=?, phone=? WHERE id=?");
        $stmt->execute([$name, $leader, $address, $day, $time, $phone, $id]);
    }
    header("Location: admin_cellules.php?status=success");
    exit;
}

// --- SUPPRESSION ---
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM cells WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_cellules.php?status=deleted");
    exit;
}

// Récupération depuis la table 'cells'
$cells = $pdo->query("SELECT * FROM cells ORDER BY name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion des Cellules (Cells)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">

    <main class="max-w-7xl mx-auto p-6 md:p-12">
        
        <div class="mb-8">
            <a href="admin_dashboard.php" class="inline-flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-churchDark group-hover:bg-churchOrange group-hover:text-white transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-churchDark transition-colors">Retour Dashboard</span>
            </a>
        </div>

        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Cellules <span class="text-churchOrange">TIOM</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Gestion technique de la table 'cells'</p>
            </div>
            <button onclick="openModal()" class="bg-churchDark text-white px-8 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition shadow-xl">
                + Nouvelle Cellule
            </button>
        </div>

        <?php if(empty($cells)): ?>
            <div class="bg-white rounded-[3rem] p-20 text-center border-2 border-dashed border-gray-200">
                <i class="fas fa-map-marked-alt text-gray-200 text-5xl mb-4"></i>
                <p class="text-gray-400 font-bold italic uppercase text-xs tracking-widest">La table 'cells' est vide</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($cells as $c): ?>
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 flex flex-col hover:shadow-xl transition-all duration-300">
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-churchOrange text-xl">
                            <i class="fas fa-users-rays"></i>
                        </div>
                        <div class="flex gap-2">
                            <button onclick='editCellule(<?= json_encode($c) ?>)' class="w-8 h-8 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition"><i class="fas fa-pen text-[10px]"></i></button>
                            <button onclick="confirmDel(<?= $c['id'] ?>)" class="w-8 h-8 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition"><i class="fas fa-trash text-[10px]"></i></button>
                        </div>
                    </div>

                    <h3 class="font-black text-churchDark uppercase italic text-lg mb-1"><?= htmlspecialchars($c['name']) ?></h3>
                    <p class="text-churchOrange text-[10px] font-black uppercase mb-4">Leader: <?= htmlspecialchars($c['leader']) ?></p>
                    
                    <div class="space-y-3 mb-6 flex-grow">
                        <div class="flex items-start gap-3 text-xs text-gray-500">
                            <i class="fas fa-location-dot mt-1 text-gray-300"></i>
                            <p class="italic"><?= htmlspecialchars($c['address']) ?></p>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <i class="fas fa-clock text-gray-300"></i>
                            <p class="font-bold uppercase tracking-tighter text-[10px]"><?= htmlspecialchars($c['meeting_day']) ?> - <?= htmlspecialchars($c['meeting_time']) ?></p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-50">
                        <span class="text-[9px] font-black text-gray-300 uppercase italic">Contact : <?= htmlspecialchars($c['phone']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <div id="celluleModal" class="fixed inset-0 bg-churchDark/90 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] p-10 shadow-2xl overflow-y-auto max-h-[95vh]">
            <h2 class="text-2xl font-black uppercase italic mb-8">Éditer <span class="text-churchOrange">Cellule</span></h2>
            
            <form method="POST" class="space-y-5">
                <input type="hidden" name="cellule_id" id="c_id">
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Nom (Name)</label>
                        <input type="text" name="name" id="c_name" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Responsable (Leader)</label>
                        <input type="text" name="leader" id="c_leader" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Adresse (Address)</label>
                    <textarea name="address" id="c_address" rows="2" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm"></textarea>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Jour</label>
                        <input type="text" name="meeting_day" id="c_day" class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Heure</label>
                        <input type="text" name="meeting_time" id="c_time" class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Téléphone</label>
                        <input type="text" name="phone" id="c_phone" class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                    </div>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="closeModal()" class="flex-1 font-black uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_cellule" class="flex-2 bg-churchDark text-white px-10 py-4 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('c_id').value = "";
            document.getElementById('c_name').value = "";
            document.getElementById('c_leader').value = "";
            document.getElementById('c_address').value = "";
            document.getElementById('c_day').value = "";
            document.getElementById('c_time').value = "";
            document.getElementById('c_phone').value = "";
            document.getElementById('celluleModal').classList.remove('hidden');
        }

        function editCellule(d) {
            document.getElementById('c_id').value = d.id;
            document.getElementById('c_name').value = d.name;
            document.getElementById('c_leader').value = d.leader;
            document.getElementById('c_address').value = d.address;
            document.getElementById('c_day').value = d.meeting_day;
            document.getElementById('c_time').value = d.meeting_time;
            document.getElementById('c_phone').value = d.phone;
            document.getElementById('celluleModal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('celluleModal').classList.add('hidden'); }

        function confirmDel(id) {
            Swal.fire({ title: 'Supprimer ?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#FF8C00' })
            .then((r) => { if(r.isConfirmed) window.location.href = "admin_cellules.php?del=" + id; });
        }
    </script>
</body>
</html>
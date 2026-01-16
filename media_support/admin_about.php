<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : "";

// --- LOGIQUE CRUD MISSIONS (Table: programs) ---
if (isset($_POST['save_mission'])) {
    $id = $_POST['mission_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'] ?? 'fas fa-cross';

    if (empty($id)) {
        $stmt = $pdo->prepare("INSERT INTO programs (title, description, icon, is_active) VALUES (?, ?, ?, 1)");
        $stmt->execute([$title, $description, $icon]);
        header("Location: admin_about.php?status=success_add");
    } else {
        $stmt = $pdo->prepare("UPDATE programs SET title = ?, description = ?, icon = ? WHERE id = ?");
        $stmt->execute([$title, $description, $icon, $id]);
        header("Location: admin_about.php?status=success_update");
    }
    exit;
}

// --- LOGIQUE CRUD HORAIRES (Table: schedules - Corrigé selon db.sql) ---
if (isset($_POST['save_schedule'])) {
    $id = $_POST['schedule_id'];
    $day = $_POST['day_name'];       
    $time = $_POST['start_time']; 
    $event_name = $_POST['event_name'];   

    if (empty($id)) {
        $stmt = $pdo->prepare("INSERT INTO schedules (day_name, start_time, event_name) VALUES (?, ?, ?)");
        $stmt->execute([$day, $time, $event_name]);
        header("Location: admin_about.php?status=success_add");
    } else {
        $stmt = $pdo->prepare("UPDATE schedules SET day_name = ?, start_time = ?, event_name = ? WHERE id = ?");
        $stmt->execute([$day, $time, $event_name, $id]);
        header("Location: admin_about.php?status=success_update");
    }
    exit;
}

// --- LOGIQUE SUPPRESSION (Tables corrigées) ---
if (isset($_GET['del_mission'])) {
    $pdo->prepare("DELETE FROM programs WHERE id = ?")->execute([$_GET['del_mission']]);
    header("Location: admin_about.php?status=success_delete"); exit;
}
if (isset($_GET['del_schedule'])) {
    $pdo->prepare("DELETE FROM schedules WHERE id = ?")->execute([$_GET['del_schedule']]);
    header("Location: admin_about.php?status=success_delete"); exit;
}

// RÉCUPÉRATION DES DONNÉES
$missions = $pdo->query("SELECT * FROM programs ORDER BY id DESC")->fetchAll();
$schedules = $pdo->query("SELECT * FROM schedules ORDER BY FIELD(day_name, 'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche')")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin About - Three In One Ministries</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
</head>
<body class="bg-gray-50 flex min-h-screen">

    <main class="flex-1 p-6 md:p-12">
        <div class="max-w-6xl mx-auto">
        <div class="mb-6">
    <a href="admin_dashboard.php" class="inline-flex items-center gap-2 group">
        <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-churchDark group-hover:bg-churchOrange group-hover:text-white transition-all duration-300">
            <i class="fas fa-arrow-left text-xs"></i>
        </div>
        <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-churchDark transition-colors">
            Retour au tableau de bord
        </span>
    </a>
</div>
            <div class="mb-12">
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Gestion <span class="text-churchOrange">Page À Propos</span></h1>
                <p class="text-gray-400 font-bold uppercase italic text-[10px] tracking-[0.3em] mt-2 text-right">Contrôle de la base de données</p>
            </div>

            <div class="mb-16">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl font-black uppercase italic text-gray-400 tracking-widest">1. Points de Mission & Doctrine</h2>
                    <button onclick="openMissionModal()" class="bg-churchDark text-white px-6 py-3 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i> Ajouter un point
                    </button>
                </div>
                
                <div class="bg-white rounded-[3rem] shadow-xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="p-8 text-[10px] font-black uppercase text-gray-400 tracking-widest">Icône / Titre</th>
                                <th class="p-8 text-[10px] font-black uppercase text-gray-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach($missions as $m): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-8">
                                    <div class="flex items-center gap-5">
                                        <div class="w-12 h-12 bg-churchOrange/10 text-churchOrange rounded-2xl flex items-center justify-center">
                                            <i class="<?= $m['icon'] ?> text-xl"></i>
                                        </div>
                                        <div>
                                            <span class="block font-black text-churchDark italic uppercase text-sm"><?= htmlspecialchars($m['title']) ?></span>
                                            <p class="text-[10px] text-gray-400 italic line-clamp-1 max-w-xs"><?= htmlspecialchars($m['description']) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-8 text-right">
                                    <button onclick='editMission(<?= json_encode($m) ?>)' class="text-blue-500 hover:text-blue-700 mx-3"><i class="fas fa-edit"></i></button>
                                    <button onclick="confirmDel(<?= $m['id'] ?>, 'mission')" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-xl font-black uppercase italic text-gray-400 tracking-widest">2. Horaires des Activités</h2>
                    <button onclick="openScheduleModal()" class="bg-churchDark text-white px-6 py-3 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i> Ajouter un horaire
                    </button>
                </div>
                
                <div class="bg-white rounded-[3rem] shadow-xl overflow-hidden border border-gray-100">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="p-8 text-[10px] font-black uppercase text-gray-400 tracking-widest">Jour</th>
                                <th class="p-8 text-[10px] font-black uppercase text-gray-400 tracking-widest">Activité & Heure</th>
                                <th class="p-8 text-[10px] font-black uppercase text-gray-400 tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach($schedules as $s): ?>
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="p-8 font-black italic uppercase text-churchOrange text-sm"><?= htmlspecialchars($s['day_name']) ?></td>
                                <td class="p-8">
                                    <span class="block font-black text-churchDark italic uppercase text-sm"><?= htmlspecialchars($s['event_name']) ?></span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter italic"><?= htmlspecialchars($s['start_time']) ?></span>
                                </td>
                                <td class="p-8 text-right">
                                    <button onclick='editSchedule(<?= json_encode($s) ?>)' class="text-blue-500 hover:text-blue-700 mx-3"><i class="fas fa-edit"></i></button>
                                    <button onclick="confirmDel(<?= $s['id'] ?>, 'schedule')" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div id="modalMission" class="fixed inset-0 bg-churchDark/80 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-xl rounded-[3rem] p-10 shadow-2xl animate-in zoom-in duration-300">
            <h3 class="text-3xl font-black uppercase italic mb-8">Éditer <span class="text-churchOrange">Mission</span></h3>
            <form method="POST" class="space-y-6">
                <input type="hidden" name="mission_id" id="m_id">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Titre du point</label>
                    <input type="text" name="title" id="m_title" required class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-churchOrange transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Icône (FontAwesome)</label>
                    <input type="text" name="icon" id="m_icon" class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm italic focus:ring-2 focus:ring-churchOrange transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Description</label>
                    <textarea name="description" id="m_desc" rows="4" required class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-churchOrange transition"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeModals()" class="flex-1 py-4 font-black uppercase italic text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_mission" class="flex-1 bg-churchDark text-white py-4 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalSchedule" class="fixed inset-0 bg-churchDark/80 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-xl rounded-[3rem] p-10 shadow-2xl animate-in zoom-in duration-300">
            <h3 class="text-3xl font-black uppercase italic mb-8">Éditer <span class="text-churchOrange">Horaire</span></h3>
            <form method="POST" class="space-y-6">
                <input type="hidden" name="schedule_id" id="s_id">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Jour (day_name)</label>
                    <select name="day_name" id="s_day" class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-churchOrange transition">
                        <option>Lundi</option><option>Mardi</option><option>Mercredi</option><option>Jeudi</option><option>Vendredi</option><option>Samedi</option><option>Dimanche</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Nom de l'activité (event_name)</label>
                    <input type="text" name="event_name" id="s_act" required class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-churchOrange transition">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Plage Horaire (start_time)</label>
                    <input type="text" name="start_time" id="s_time" required placeholder="Ex: 09:00 - 12:00" class="w-full bg-gray-50 border-none rounded-2xl p-4 text-sm font-bold italic focus:ring-2 focus:ring-churchOrange transition">
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeModals()" class="flex-1 py-4 font-black uppercase italic text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_schedule" class="flex-1 bg-churchDark text-white py-4 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- ALERTES ---
        const status = "<?= $status ?>";
        if(status.includes('success')) Swal.fire({ icon: 'success', title: 'Opération réussie !', confirmButtonColor: '#FF8C00' });

        // --- SUPPRESSION ---
        function confirmDel(id, type) {
            Swal.fire({
                title: 'Es-tu sûr ?',
                text: "Cette action est irréversible !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#FF8C00',
                cancelButtonColor: '#1a1a1a',
                confirmButtonText: 'Oui, supprimer'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = `admin_about.php?del_${type}=${id}`;
            });
        }

        // --- GESTION MODALS ---
        function openMissionModal() { document.getElementById('m_id').value = ""; document.getElementById('modalMission').classList.remove('hidden'); }
        function openScheduleModal() { document.getElementById('s_id').value = ""; document.getElementById('modalSchedule').classList.remove('hidden'); }
        function closeModals() { document.getElementById('modalMission').classList.add('hidden'); document.getElementById('modalSchedule').classList.add('hidden'); }

        function editMission(d) {
            document.getElementById('m_id').value = d.id;
            document.getElementById('m_title').value = d.title;
            document.getElementById('m_icon').value = d.icon;
            document.getElementById('m_desc').value = d.description;
            document.getElementById('modalMission').classList.remove('hidden');
        }

        function editSchedule(d) {
            document.getElementById('s_id').value = d.id;
            document.getElementById('s_day').value = d.day_name;
            document.getElementById('s_act').value = d.event_name;
            document.getElementById('s_time').value = d.start_time;
            document.getElementById('modalSchedule').classList.remove('hidden');
        }
    </script>
</body>
</html>
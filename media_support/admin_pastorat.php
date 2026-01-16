<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$status = $_GET['status'] ?? "";

// --- LOGIQUE ENREGISTREMENT ---
if (isset($_POST['save_pastor'])) {
    $id = $_POST['pastor_id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $bio = $_POST['bio'];
    
    $image = null;
    if (!empty($_FILES['image']['tmp_name'])) {
        if ($_FILES['image']['size'] > 2 * 1024 * 1024) { // Max 2Mo
            header("Location: admin_pastorat.php?status=error_size");
            exit;
        }
        $image = file_get_contents($_FILES['image']['tmp_name']);
    }

    try {
        if (empty($id)) {
            $sql = "INSERT INTO pastors (name, role, bio, photo) VALUES (?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$name, $role, $bio, $image]);
        } else {
            if ($image) {
                $sql = "UPDATE pastors SET name=?, role=?, bio=?, photo=? WHERE id=?";
                $pdo->prepare($sql)->execute([$name, $role, $bio, $image, $id]);
            } else {
                $sql = "UPDATE pastors SET name=?, role=?, bio=? WHERE id=?";
                $pdo->prepare($sql)->execute([$name, $role, $bio, $id]);
            }
        }
        header("Location: admin_pastorat.php?status=success");
    } catch (PDOException $e) {
        header("Location: admin_pastorat.php?status=error_db");
    }
    exit;
}

// --- SUPPRESSION ---
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM pastors WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_pastorat.php?status=deleted");
    exit;
}

$pastors = $pdo->query("SELECT * FROM pastors ORDER BY name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestion Pastorale</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">

    <main class="max-w-6xl mx-auto p-6 md:p-12">
        <div class="mb-8">
            <a href="admin_dashboard.php" class="inline-flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-churchDark group-hover:bg-churchOrange group-hover:text-white transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-churchDark transition-colors">Dashboard</span>
            </a>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Équipe <span class="text-churchOrange">Pastorale</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Gestion des serviteurs de Dieu</p>
            </div>
            <button onclick="openModal()" class="bg-churchDark text-white px-8 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition shadow-xl">
                + Ajouter un pasteur
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($pastors as $p): ?>
            <div class="bg-white rounded-[3rem] p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center hover:shadow-xl transition-all duration-300 group">
                <div class="relative w-32 h-32 mb-6">
                    <div class="w-full h-full rounded-[2rem] overflow-hidden bg-gray-100 border-4 border-white shadow-lg">
                        <?php if($p['photo']): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($p['photo']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-gray-300 text-3xl">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button onclick='editPastor(<?= json_encode($p) ?>)' class="absolute -bottom-2 -right-2 w-10 h-10 rounded-xl bg-churchDark text-white flex items-center justify-center hover:bg-churchOrange transition shadow-lg">
                        <i class="fas fa-pen text-xs"></i>
                    </button>
                </div>

                <h3 class="font-black text-churchDark uppercase italic text-lg mb-1"><?= htmlspecialchars($p['name']) ?></h3>
                <p class="text-churchOrange text-[10px] font-black uppercase mb-4 tracking-widest"><?= htmlspecialchars($p['role']) ?></p>
                <p class="text-gray-400 text-xs italic mb-6 line-clamp-2"><?= htmlspecialchars($p['bio']) ?></p>

                <button onclick="confirmDel(<?= $p['id'] ?>)" class="text-[10px] font-black uppercase text-red-300 hover:text-red-500 transition-colors">
                    <i class="fas fa-trash-alt mr-2"></i> Supprimer le profil
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="pastorModal" class="fixed inset-0 bg-churchDark/90 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-xl rounded-[3rem] p-10 shadow-2xl overflow-y-auto max-h-[90vh]">
            <h2 class="text-2xl font-black uppercase italic mb-8">Fiche <span class="text-churchOrange">Pastorale</span></h2>
            <form method="POST" enctype="multipart/form-data" class="space-y-5">
                <input type="hidden" name="pastor_id" id="p_id">
                
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Nom complet</label>
                    <input type="text" name="name" id="p_name" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Rôle / Titre</label>
                    <input type="text" name="role" id="p_role" placeholder="Ex: Pasteur Principal" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Biographie courte</label>
                    <textarea name="bio" id="p_bio" rows="3" class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 ml-2 mb-1">Photo de profil</label>
                    <input type="file" name="image" class="w-full p-4 bg-gray-50 border-none rounded-2xl text-xs font-bold italic">
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="closeModal()" class="flex-1 font-black uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_pastor" class="flex-2 bg-churchDark text-white px-10 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Alertes SweetAlert
        const status = "<?= $status ?>";
        if(status === 'success') Swal.fire({ icon: 'success', title: 'Réussi', text: 'Profil mis à jour.', confirmButtonColor: '#FF8C00' });
        if(status === 'deleted') Swal.fire({ icon: 'success', title: 'Supprimé', text: 'Le pasteur a été retiré.', confirmButtonColor: '#1a1a1a' });
        if(status === 'error_size') Swal.fire({ icon: 'error', title: 'Image trop lourde', text: 'Max 2 Mo.', confirmButtonColor: '#FF8C00' });

        function openModal() {
            document.getElementById('p_id').value = "";
            document.getElementById('p_name').value = "";
            document.getElementById('p_role').value = "";
            document.getElementById('p_bio').value = "";
            document.getElementById('pastorModal').classList.remove('hidden');
        }

        function editPastor(data) {
            document.getElementById('p_id').value = data.id;
            document.getElementById('p_name').value = data.name;
            document.getElementById('p_role').value = data.role;
            document.getElementById('p_bio').value = data.bio;
            document.getElementById('pastorModal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('pastorModal').classList.add('hidden'); }

        function confirmDel(id) {
            Swal.fire({
                title: 'Supprimer ce profil ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui, supprimer'
            }).then((r) => { if(r.isConfirmed) window.location.href = "admin_pastorat.php?del=" + id; });
        }
    </script>
</body>
</html>
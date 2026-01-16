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
if (isset($_POST['save_video'])) {
    $id = $_POST['video_id'];
    $title = $_POST['title'];
    $url = $_POST['video_url'];
    $category = $_POST['category'] ?? "";
    $description = $_POST['description'] ?? "";

    try {
        if (empty($id)) {
            $sql = "INSERT INTO videos (title, video_url, category, description, published_at) VALUES (?, ?, ?, ?, NOW())";
            $pdo->prepare($sql)->execute([$title, $url, $category, $description]);
        } else {
            $sql = "UPDATE videos SET title=?, video_url=?, category=?, description=? WHERE id=?";
            $pdo->prepare($sql)->execute([$title, $url, $category, $description, $id]);
        }
        header("Location: admin_videos.php?status=success");
    } catch (PDOException $e) {
        header("Location: admin_videos.php?status=error&msg=" . urlencode($e->getMessage()));
    }
    exit;
}

// --- SUPPRESSION ---
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM videos WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_videos.php?status=deleted");
    exit;
}

// --- RÉCUPÉRATION ---
try {
    $videos = $pdo->query("SELECT * FROM videos ORDER BY published_at DESC")->fetchAll();
} catch (PDOException $e) {
    $videos = $pdo->query("SELECT * FROM videos ORDER BY id DESC")->fetchAll();
}

function getYouTubeID($url) {
    parse_str(parse_url($url, PHP_URL_QUERY), $vars);
    return $vars['v'] ?? null;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Vidéos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 min-h-screen font-sans">

    <main class="max-w-7xl mx-auto p-6 md:p-12">
        <div class="mb-8">
            <a href="admin_dashboard.php" class="inline-flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-churchDark group-hover:bg-churchOrange group-hover:text-white transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-gray-400 group-hover:text-churchDark">Dashboard</span>
            </a>
        </div>

        <div class="flex justify-between items-end mb-12">
            <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Média <span class="text-churchOrange">Vidéos</span></h1>
            <button onclick="openModal()" class="bg-churchDark text-white px-8 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition shadow-xl">
                + Ajouter une vidéo
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach($videos as $v): ?>
            <?php $ytId = getYouTubeID($v['video_url']); ?>
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                <div class="relative h-44 bg-black">
                    <?php if($ytId): ?>
                        <img src="https://img.youtube.com/vi/<?= $ytId ?>/mqdefault.jpg" class="w-full h-full object-cover opacity-70">
                    <?php endif; ?>
                    <div class="absolute top-4 right-4 flex gap-2">
                        <button onclick='editVideo(<?= json_encode($v) ?>)' class="w-8 h-8 rounded-full bg-white text-blue-500 flex items-center justify-center shadow-md"><i class="fas fa-pen text-[10px]"></i></button>
                        <button onclick="confirmDel(<?= $v['id'] ?>)" class="w-8 h-8 rounded-full bg-white text-red-500 flex items-center justify-center shadow-md"><i class="fas fa-trash text-[10px]"></i></button>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-[9px] font-black text-churchOrange uppercase"><?= htmlspecialchars($v['category'] ?: 'Général') ?></span>
                    <h3 class="font-bold text-churchDark uppercase text-sm line-clamp-1"><?= htmlspecialchars($v['title']) ?></h3>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="videoModal" class="fixed inset-0 bg-churchDark/90 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-xl rounded-[3rem] p-10 shadow-2xl">
            <h2 class="text-2xl font-black uppercase italic mb-8">Détails <span class="text-churchOrange">Vidéo</span></h2>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="video_id" id="v_id">
                
                <input type="text" name="title" id="v_title" placeholder="Titre de la vidéo" required 
                       class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                
                <input type="url" name="video_url" id="v_url" placeholder="Lien YouTube" required 
                       class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold text-sm">
                
                <select name="category" id="v_category" class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm text-gray-400">
                    <option value="">-- Catégorie (Optionnel) --</option>
                    <option value="Culte">Culte</option>
                    <option value="Louange">Louange</option>
                    <option value="Enseignement">Enseignement</option>
                </select>

                <textarea name="description" id="v_desc" placeholder="Description" rows="2" 
                          class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm"></textarea>
                
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 font-black uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_video" class="flex-2 bg-churchDark text-white px-10 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Gestion discrète des notifications post-action uniquement
        const status = "<?= $status ?>";
        const msg = "<?= $_GET['msg'] ?? '' ?>";

        if(status === 'success') {
            Swal.fire({ icon: 'success', title: 'Réussi', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        } else if(status === 'deleted') {
            Swal.fire({ icon: 'success', title: 'Supprimé', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, iconColor: '#1a1a1a' });
        } else if(status === 'error') {
            Swal.fire({ icon: 'error', title: 'Erreur SQL', text: msg, confirmButtonColor: '#FF8C00' });
        }

        function openModal() {
            document.getElementById('v_id').value = "";
            document.getElementById('v_title').value = "";
            document.getElementById('v_url').value = "";
            document.getElementById('v_category').value = "";
            document.getElementById('v_desc').value = "";
            document.getElementById('videoModal').classList.remove('hidden');
        }

        function editVideo(data) {
            document.getElementById('v_id').value = data.id;
            document.getElementById('v_title').value = data.title;
            document.getElementById('v_url').value = data.video_url;
            document.getElementById('v_category').value = data.category;
            document.getElementById('v_desc').value = data.description;
            document.getElementById('videoModal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('videoModal').classList.add('hidden'); }

        function confirmDel(id) {
            Swal.fire({
                title: 'Supprimer ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui'
            }).then((r) => { if(r.isConfirmed) window.location.href = "admin_videos.php?del=" + id; });
        }
    </script>
</body>
</html>
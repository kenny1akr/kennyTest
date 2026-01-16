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
if (isset($_POST['save_event'])) {
    $id = $_POST['event_id'];
    $title = $_POST['title'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    
    $image = null;
    if (!empty($_FILES['image']['tmp_name'])) {
        // Vérification de la taille (max 5Mo) pour éviter l'erreur MySQL Gone Away
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            header("Location: admin_events.php?status=error_size");
            exit;
        }
        $image = file_get_contents($_FILES['image']['tmp_name']);
    }

    try {
        if (empty($id)) {
            $sql = "INSERT INTO events (title, event_date, event_time, location, description, image_blob) VALUES (?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([$title, $date, $time, $location, $description, $image]);
        } else {
            if ($image) {
                $sql = "UPDATE events SET title=?, event_date=?, event_time=?, location=?, description=?, image_blob=? WHERE id=?";
                $pdo->prepare($sql)->execute([$title, $date, $time, $location, $description, $image, $id]);
            } else {
                $sql = "UPDATE events SET title=?, event_date=?, event_time=?, location=?, description=? WHERE id=?";
                $pdo->prepare($sql)->execute([$title, $date, $time, $location, $description, $id]);
            }
        }
        header("Location: admin_events.php?status=success");
    } catch (PDOException $e) {
        header("Location: admin_events.php?status=error_db");
    }
    exit;
}

// --- SUPPRESSION ---
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM events WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_events.php?status=deleted");
    exit;
}

$events = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Événements</title>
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
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-churchDark">Dashboard</span>
            </a>
        </div>

        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Agenda <span class="text-churchOrange">Events</span></h1>
            </div>
            <button onclick="openModal()" class="bg-churchDark text-white px-8 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition shadow-xl">
                + Ajouter un événement
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach($events as $e): ?>
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm border border-gray-100 hover:shadow-2xl transition-all duration-500">
                <div class="relative h-48 bg-gray-200">
                    <?php if($e['image_blob']): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($e['image_blob']) ?>" class="w-full h-full object-cover">
                    <?php endif; ?>
                    <div class="absolute top-4 right-4 flex gap-2">
                        <button onclick='editEvent(<?= json_encode($e) ?>)' class="w-8 h-8 rounded-full bg-white/90 text-blue-500 flex items-center justify-center shadow-lg"><i class="fas fa-pen text-[10px]"></i></button>
                        <button onclick="confirmDel(<?= $e['id'] ?>)" class="w-8 h-8 rounded-full bg-white/90 text-red-500 flex items-center justify-center shadow-lg"><i class="fas fa-trash text-[10px]"></i></button>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="font-black text-churchDark uppercase italic text-lg mb-2"><?= htmlspecialchars($e['title']) ?></h3>
                    <p class="text-[10px] font-bold text-churchOrange uppercase mb-4 italic"><i class="fas fa-calendar mr-2"></i><?= $e['event_date'] ?> à <?= $e['event_time'] ?></p>
                    <div class="text-[10px] font-bold text-gray-400 uppercase italic"><i class="fas fa-location-dot mr-2"></i><?= htmlspecialchars($e['location']) ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="eventModal" class="fixed inset-0 bg-churchDark/90 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] p-10 shadow-2xl">
            <h2 class="text-2xl font-black uppercase italic mb-8">Détails <span class="text-churchOrange">Événement</span></h2>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="event_id" id="e_id">
                <input type="text" name="title" id="e_title" placeholder="Titre" required class="w-full p-4 bg-gray-50 rounded-2xl font-bold italic text-sm border-none">
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="event_date" id="e_date" required class="w-full p-4 bg-gray-50 rounded-2xl font-bold text-sm border-none">
                    <input type="time" name="event_time" id="e_time" class="w-full p-4 bg-gray-50 rounded-2xl font-bold text-sm border-none">
                </div>
                <input type="text" name="location" id="e_location" placeholder="Lieu" required class="w-full p-4 bg-gray-50 rounded-2xl font-bold italic text-sm border-none">
                <textarea name="description" id="e_desc" placeholder="Description" rows="3" class="w-full p-4 bg-gray-50 rounded-2xl font-bold italic text-sm border-none"></textarea>
                <input type="file" name="image" class="w-full p-4 bg-gray-50 rounded-2xl text-xs font-bold border-none">
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 font-black uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_event" class="flex-2 bg-churchDark text-white px-10 py-4 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- GESTION DES ALERTES SWEETALERT ---
        const status = "<?= $status ?>";
        
        if(status === 'success') {
            Swal.fire({ icon: 'success', title: 'Réussi !', text: 'L\'événement a été enregistré.', confirmButtonColor: '#FF8C00' });
        } else if(status === 'deleted') {
            Swal.fire({ icon: 'success', title: 'Supprimé', text: 'L\'événement a été retiré de l\'agenda.', confirmButtonColor: '#1a1a1a' });
        } else if(status === 'error_size') {
            Swal.fire({ icon: 'error', title: 'Image trop lourde', text: 'L\'affiche ne doit pas dépasser 5 Mo.', confirmButtonColor: '#FF8C00' });
        } else if(status === 'error_db') {
            Swal.fire({ icon: 'error', title: 'Erreur Serveur', text: 'Impossible de communiquer avec la base de données.', confirmButtonColor: '#1a1a1a' });
        }

        function openModal() { document.getElementById('eventModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('eventModal').classList.add('hidden'); }
        
        function editEvent(data) {
            document.getElementById('e_id').value = data.id;
            document.getElementById('e_title').value = data.title;
            document.getElementById('e_date').value = data.event_date;
            document.getElementById('e_time').value = data.event_time;
            document.getElementById('e_location').value = data.location;
            document.getElementById('e_desc').value = data.description;
            openModal();
        }

        function confirmDel(id) {
            Swal.fire({
                title: 'Supprimer ?',
                text: "Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui, supprimer'
            }).then((r) => { if(r.isConfirmed) window.location.href = "admin_events.php?del=" + id; });
        }
    </script>
</body>
</html>
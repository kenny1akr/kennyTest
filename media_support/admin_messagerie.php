<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// --- LOGIQUE DE SUPPRESSION ---
if (isset($_GET['delete_id'])) {
    // On utilise le nom exact de ta table : public_chat
    $stmt = $pdo->prepare("DELETE FROM public_chat WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header("Location: admin_messagerie.php?status=deleted");
    exit;
}

// --- RÉCUPÉRATION DES MESSAGES ---
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM public_chat"; // Table public_chat

if (!empty($search)) {
    // Filtrage sur le nom de l'utilisateur ou le contenu du message
    $sql .= " WHERE message LIKE :search OR user_name LIKE :search";
    $stmt = $pdo->prepare($sql . " ORDER BY created_at DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    // On récupère les 100 derniers messages pour la modération
    $stmt = $pdo->query($sql . " ORDER BY created_at DESC LIMIT 100");
}
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Modération public_chat</title>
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
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 group-hover:text-churchDark transition-colors">Retour Dashboard</span>
            </a>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Modération <span class="text-churchOrange">Public Chat</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Nettoyage de l'Espace de Communion (Table: public_chat)</p>
            </div>

            <form method="GET" class="flex gap-2 w-full md:w-auto">
                <input type="text" name="search" placeholder="Rechercher un message..." value="<?= htmlspecialchars($search) ?>" 
                       class="px-5 py-3 rounded-2xl border-none bg-white shadow-sm font-bold text-xs focus:ring-2 focus:ring-churchOrange w-full md:w-80">
                <button type="submit" class="bg-churchDark text-white p-4 rounded-2xl hover:bg-churchOrange transition shadow-lg">
                    <i class="fas fa-search text-xs"></i>
                </button>
            </form>
        </div>

        <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="p-6 text-[10px] font-black uppercase text-gray-400 italic">Auteur (user_name)</th>
                            <th class="p-6 text-[10px] font-black uppercase text-gray-400 italic">Message</th>
                            <th class="p-6 text-[10px] font-black uppercase text-gray-400 italic">Date</th>
                            <th class="p-6 text-[10px] font-black uppercase text-gray-400 italic text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php if(empty($messages)): ?>
                            <tr>
                                <td colspan="4" class="p-20 text-center text-gray-300 italic font-bold">La table public_chat ne contient aucun message correspondant.</td>
                            </tr>
                        <?php else: foreach($messages as $m): ?>
                            <tr class="hover:bg-gray-50/50 transition group">
                                <td class="p-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-churchDark text-churchOrange flex items-center justify-center text-[10px] font-black italic">
                                            <?= strtoupper(substr($m['user_name'] ?? 'U', 0, 1)) ?>
                                        </div>
                                        <span class="text-xs font-black text-churchDark uppercase italic"><?= htmlspecialchars($m['user_name'] ?? 'Anonyme') ?></span>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <div class="max-w-md text-sm text-gray-600 bg-gray-50 p-4 rounded-2xl rounded-tl-none italic border border-gray-100">
                                        <?= htmlspecialchars($m['message']) ?>
                                    </div>
                                </td>
                                <td class="p-6">
                                    <span class="text-[10px] font-bold text-gray-400 italic">
                                        <?= isset($m['created_at']) ? date('d/m/Y H:i', strtotime($m['created_at'])) : 'Date inconnue' ?>
                                    </span>
                                </td>
                                <td class="p-6 text-right">
                                    <button onclick="confirmDelete(<?= $m['id'] ?>)" class="bg-red-50 text-red-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-red-500 hover:text-white transition">
                                        <i class="fas fa-trash-can mr-1"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Supprimer ce message ?',
                text: "Cette action retirera le message de la table public_chat.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui, effacer',
                cancelButtonText: 'Annuler',
                borderRadius: '2rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_messagerie.php?delete_id=' + id;
                }
            })
        }

        // Notification si succès
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('status') === 'deleted') {
            Swal.fire({
                icon: 'success',
                title: 'Message supprimé de public_chat',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    </script>
</body>
</html>
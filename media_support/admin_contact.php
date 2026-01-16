<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// --- MARQUER COMME LU ---
if (isset($_GET['read'])) {
    // Utilisation du nom exact : contact_messages
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'lu' WHERE id = ?");
    $stmt->execute([$_GET['read']]);
    header("Location: admin_contact.php");
    exit;
}

// --- SUPPRESSION ---
if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_contact.php?status=deleted");
    exit;
}

// Récupération des messages depuis 'contact_messages'
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
$unread_count = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'non-lu'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Boîte de Réception</title>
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
                <h1 class="text-4xl font-black text-churchDark uppercase italic tracking-tighter">Messages <span class="text-churchOrange">Contact</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">
                    Table: contact_messages | <span class="text-churchOrange"><?= $unread_count ?> non lu(s)</span>
                </p>
            </div>
        </div>

        <div class="space-y-6">
            <?php if(empty($messages)): ?>
                <div class="bg-white rounded-[3rem] p-20 text-center border-2 border-dashed border-gray-200">
                    <i class="fas fa-envelope-open-text text-gray-100 text-6xl mb-4"></i>
                    <p class="text-gray-400 font-bold italic uppercase text-xs tracking-widest">Aucun message pour le moment</p>
                </div>
            <?php else: foreach($messages as $m): ?>
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border <?= $m['status'] == 'non-lu' ? 'border-l-8 border-l-churchOrange border-gray-100' : 'border-gray-100 opacity-80' ?> transition-all hover:shadow-xl">
                    <div class="flex flex-col md:flex-row justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="px-4 py-1 bg-churchDark text-white text-[10px] font-black uppercase italic rounded-full">
                                    <?= htmlspecialchars($m['full_name']) ?>
                                </div>
                                <span class="text-[10px] font-bold text-gray-400 italic"><?= htmlspecialchars($m['email']) ?></span>
                            </div>
                            
                            <h3 class="font-black text-churchDark uppercase italic text-lg mb-4">
                                <?= !empty($m['subject']) ? htmlspecialchars($m['subject']) : 'Sans objet' ?>
                            </h3>
                            
                            <div class="bg-gray-50 p-6 rounded-[2rem] rounded-tl-none border border-gray-100 text-gray-600 italic text-sm leading-relaxed mb-4">
                                "<?= nl2br(htmlspecialchars($m['message'])) ?>"
                            </div>

                            <div class="flex items-center gap-4">
                                <span class="text-[9px] font-black text-gray-300 uppercase tracking-widest">
                                    Reçu le <?= date('d/m/Y à H:i', strtotime($m['created_at'])) ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex md:flex-col gap-3 justify-end items-center">
                            <?php if($m['status'] == 'non-lu'): ?>
                                <a href="?read=<?= $m['id'] ?>" class="w-12 h-12 rounded-2xl bg-green-50 text-green-500 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all shadow-sm" title="Marquer comme lu">
                                    <i class="fas fa-check"></i>
                                </a>
                            <?php endif; ?>
                            
                            <a href="mailto:<?= $m['email'] ?>" class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all shadow-sm" title="Répondre">
                                <i class="fas fa-reply-all"></i>
                            </a>

                            <button onclick="confirmDel(<?= $m['id'] ?>)" class="w-12 h-12 rounded-2xl bg-red-50 text-red-400 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm" title="Supprimer">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </main>

    <script>
        function confirmDel(id) {
            Swal.fire({
                title: 'Supprimer ce message ?',
                text: "Cette action est définitive.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                borderRadius: '2rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'admin_contact.php?del=' + id;
                }
            })
        }

        // Notification de succès
        const urlParams = new URLSearchParams(window.location.search);
        if(urlParams.get('status') === 'deleted') {
            Swal.fire({
                icon: 'success',
                title: 'Message effacé',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    </script>
</body>
</html>
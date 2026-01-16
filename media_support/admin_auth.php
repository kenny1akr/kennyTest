<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Récupération des filtres
$filter_dept = $_GET['dept'] ?? '';
$search = $_GET['search'] ?? '';

// Construction de la requête pour inclure toutes les nouvelles colonnes
$query = "SELECT * FROM users WHERE 1=1";
$params = [];

if (!empty($filter_dept)) {
    $query .= " AND department = ?";
    $params[] = $filter_dept;
}

if (!empty($search)) {
    $query .= " AND (full_name LIKE ? OR email LIKE ? OR city LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Statistiques
$total_members = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Registre des Membres - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen font-sans">

    <main class="p-4 md:p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-black uppercase italic text-churchDark">Registre <span class="text-churchOrange">Digital</span></h1>
                    <p class="text-gray-400 font-bold text-xs uppercase tracking-widest">Gestion des fiches d'engagement (Total: <?= $total_members ?>)</p>
                </div>
                <a href="admin_dashboard.php" class="bg-white p-3 rounded-xl shadow-sm hover:text-churchOrange transition">
                    <i class="fas fa-th-large mr-2"></i> Dashboard
                </a>
            </div>

            <form class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Rechercher un nom, email ou ville..." class="p-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-churchOrange font-medium">
                
                <select name="dept" class="p-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-churchOrange font-bold text-gray-500">
                    <option value="">Tous les départements</option>
                    <option value="Chorale" <?= $filter_dept == 'Chorale' ? 'selected' : '' ?>>Chorale</option>
                    <option value="Média" <?= $filter_dept == 'Média' ? 'selected' : '' ?>>Média & Technique</option>
                    <option value="Jeunesse" <?= $filter_dept == 'Jeunesse' ? 'selected' : '' ?>>Jeunesse</option>
                    <option value="Visiteur" <?= $filter_dept == 'Visiteur' ? 'selected' : '' ?>>Visiteur</option>
                </select>

                <button type="submit" class="bg-churchDark text-white rounded-2xl font-black uppercase italic hover:bg-churchOrange transition">Filtrer les données</button>
            </form>

            <div class="grid gap-6">
                <?php if(empty($users)): ?>
                    <div class="bg-white p-20 text-center rounded-[3rem] shadow-sm border border-dashed border-gray-300">
                        <i class="fas fa-user-slash text-4xl text-gray-200 mb-4"></i>
                        <p class="text-gray-400 font-bold uppercase italic">Aucun membre trouvé dans le registre</p>
                    </div>
                <?php else: foreach($users as $user): ?>
                    <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between gap-6 hover:shadow-md transition">
                        
                        <div class="flex gap-6 items-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center text-2xl text-churchOrange font-black shadow-inner">
                                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <h3 class="text-xl font-black uppercase italic text-churchDark leading-none mb-1"><?= htmlspecialchars($user['full_name']) ?></h3>
                                <div class="flex flex-wrap gap-3 mt-2">
                                    <span class="text-[10px] font-black uppercase px-3 py-1 bg-churchOrange/10 text-churchOrange rounded-full"><?= htmlspecialchars($user['department']) ?></span>
                                    <span class="text-[10px] font-black uppercase px-3 py-1 bg-gray-100 text-gray-500 rounded-full italic">
                                        <i class="fas fa-tint mr-1"></i> Baptisé: <?= $user['baptized'] ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 flex-1 md:px-10 border-t md:border-t-0 md:border-l border-gray-100 pt-6 md:pt-0">
                            <div>
                                <p class="text-[9px] font-black uppercase text-gray-400">Contact</p>
                                <p class="text-xs font-bold"><?= htmlspecialchars($user['phone']) ?></p>
                                <p class="text-[10px] text-gray-400 truncate"><?= htmlspecialchars($user['email']) ?></p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black uppercase text-gray-400">Localisation</p>
                                <p class="text-xs font-bold"><?= htmlspecialchars($user['city']) ?></p>
                                <p class="text-[10px] text-gray-400 italic"><?= htmlspecialchars($user['address']) ?></p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black uppercase text-gray-400">Né(e) le</p>
                                <p class="text-xs font-bold"><?= date('d/m/Y', strtotime($user['birth_date'])) ?></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="admin_member_profile.php?id=<?= $user['id'] ?>" 
                            class="bg-churchDark text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase italic hover:bg-churchOrange transition shadow-lg flex items-center gap-2">
                            <i class="fas fa-eye"></i> Voir Plus
                            </a>
                            
                            <button onclick="confirmDelete(<?= $user['id'] ?>)" class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-300 hover:bg-red-500 hover:text-white transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Supprimer du registre ?',
                text: "Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#FF8C00',
                cancelButtonColor: '#1a1a1a',
                confirmButtonText: 'OUI, SUPPRIMER',
                cancelButtonText: 'ANNULER'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'process_delete_user.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>
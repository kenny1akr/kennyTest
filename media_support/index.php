<?php
session_start();
require_once '../config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Vérification du mot de passe (en supposant qu'il soit haché en BD)
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_user'] = $user['username'];
            
            // Mise à jour de la date de connexion
            $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
            
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Identifiants invalides.";
        }
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="index.php" class="inline-block mb-4">
                <img src="../../simple_church_website/logo.png" alt="Logo" class="h-16 w-auto mx-auto bg-churchDark p-2 rounded-xl">
            </a>
            <h1 class="text-2xl font-black uppercase italic text-churchDark">Espace <span class="text-churchOrange">Admin</span></h1>
            <p class="text-gray-500 text-xs font-bold uppercase tracking-widest mt-2 italic">Three In One Ministries</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-churchOrange/5 rounded-bl-full"></div>
            
            <?php if($error): ?>
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm italic font-medium animate-pulse">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] mb-2 ml-1">Nom d'utilisateur</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-user text-xs"></i>
                        </span>
                        <input type="text" name="username" required
                            class="w-full pl-10 pr-4 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange transition italic text-sm"
                            placeholder="admin_tiom">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase text-gray-400 tracking-[0.2em] mb-2 ml-1">Mot de passe</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-lock text-xs"></i>
                        </span>
                        <input type="password" name="password" required
                            class="w-full pl-10 pr-4 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange transition italic text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-churchDark text-white py-4 rounded-2xl font-black uppercase text-xs tracking-[0.3em] hover:bg-churchOrange transition duration-500 shadow-lg flex items-center justify-center gap-3 group">
                    Se connecter
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-gray-400 text-[10px] font-bold uppercase tracking-widest">
            &copy; <?= date('Y') ?> TIOM Press Office • Accès Restreint
        </p>
    </div>

</body>
</html>
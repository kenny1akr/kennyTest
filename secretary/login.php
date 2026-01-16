<?php
session_start();
require_once '../config.php';

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    // Simulation de vérification (à adapter avec password_verify et votre table admins)
    if ($user === "admin" && $pass === "tiom2026") {
        $_SESSION['admin_user'] = "Secrétaire General";
        header("Location: secretary_home.php");
        exit;
    } else {
        $error = "Accès refusé. Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - TIOM Finance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }</script>
</head>
<body class="bg-[#1a1a1a] h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-[3rem] p-8 md:p-12 shadow-2xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-50 rounded-full -mr-16 -mt-16"></div>
        
        <div class="relative z-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black uppercase italic tracking-tighter">TIOM <span class="text-churchOrange">FINANCE</span></h1>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Authentification Secrétariat</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-[10px] font-black uppercase mb-6 text-center italic border border-red-100 animate-bounce">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-2">Utilisateur</label>
                    <div class="relative mt-1">
                        <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        <input type="text" name="username" required class="w-full bg-gray-50 border-none rounded-2xl p-4 pl-12 font-bold outline-none focus:ring-2 focus:ring-churchOrange transition-all">
                    </div>
                </div>

                <div>
                    <label class="text-[9px] font-black uppercase text-gray-400 ml-2">Mot de passe</label>
                    <div class="relative mt-1">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        <input type="password" name="password" required class="w-full bg-gray-50 border-none rounded-2xl p-4 pl-12 font-bold outline-none focus:ring-2 focus:ring-churchOrange transition-all">
                    </div>
                </div>

                <button type="submit" class="w-full bg-churchDark text-white p-5 rounded-2xl font-black uppercase italic tracking-widest hover:bg-churchOrange transition-all shadow-xl mt-4">
                    Ouvrir la session <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>

            <p class="text-center mt-10 text-[9px] font-black uppercase text-gray-300 tracking-[0.2em]">Three In One Ministries • Bujumbura 2026</p>
        </div>
    </div>

</body>
</html>
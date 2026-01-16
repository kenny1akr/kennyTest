<?php
require_once './config.php'; 
$status = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = htmlspecialchars($_POST['full_name']);
    $birth_date = htmlspecialchars($_POST['birth_date']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $department = htmlspecialchars($_POST['department']);
    $baptized = htmlspecialchars($_POST['baptized'] ?? 'Non');

    try {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $status = "exists";
        } else {
            $sql = "INSERT INTO users (full_name, birth_date, email, phone, address, city, department, baptized, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$full_name, $birth_date, $email, $phone, $address, $city, $department, $baptized])) {
                $status = "success";
            }
        }
    } catch (PDOException $e) {
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three In One Ministries - Inscription Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        churchOrange: '#FF8C00',
                        churchDark: '#1a1a1a',
                    }
                }
            }
        }
    </script>
    <style>
        .form-paper {
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">

    <audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <?php include_once './assets/navbar.php'; ?>

    <div class="pt-32 pb-20 px-4">
        <div class="max-w-4xl mx-auto bg-white shadow-2xl rounded-sm border-t-[12px] border-churchOrange overflow-hidden">
            
            <div class="p-8 border-b border-dashed border-gray-300 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-black text-churchDark uppercase tracking-tighter italic">Fiche d'Engagement Membre</h1>
                    <p class="text-churchOrange font-bold uppercase text-xs tracking-widest mt-1">Nouveau Registre des Disciples</p>
                </div>
                <div class="text-right">
                    <img src="logo.png" class="h-16 mx-auto md:ml-auto opacity-80">
                </div>
            </div>

            <form method="POST" class="p-8 md:p-12 space-y-10 form-paper">
                
                <div class="space-y-6">
                    <div class="flex items-center gap-3 border-b-2 border-churchDark pb-2">
                        <span class="bg-churchDark text-white w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs">01</span>
                        <h2 class="font-black uppercase text-sm tracking-widest">Informations Personnelles</h2>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Nom Complet</label>
                            <input type="text" name="full_name" required placeholder="Nom..." class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent text-lg font-medium italic">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Date de Naissance</label>
                            <input type="date" name="birth_date" required class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Email Officiel</label>
                            <input type="email" name="email" required placeholder="email@exemple.com" class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Téléphone</label>
                            <input type="tel" name="phone" required placeholder="+243..." class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 border-b-2 border-churchDark pb-2">
                        <span class="bg-churchDark text-white w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs">02</span>
                        <h2 class="font-black uppercase text-sm tracking-widest">Localisation</h2>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="md:col-span-2 space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Adresse</label>
                            <input type="text" name="address" required placeholder="Quartier, Avenue..." class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Ville</label>
                            <input type="text" name="city" required placeholder="Ville" class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 border-b-2 border-churchDark pb-2">
                        <span class="bg-churchDark text-white w-6 h-6 rounded-full flex items-center justify-center font-bold text-xs">03</span>
                        <h2 class="font-black uppercase text-sm tracking-widest">Département</h2>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6 items-end">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Choisir un service</label>
                            <select name="department" class="w-full border-b-2 border-gray-200 focus:border-churchOrange outline-none py-2 bg-transparent font-bold">
                                <option value="Visiteur">Aucun (Visiteur)</option>
                                <option value="Chorale">Chorale / Louange</option>
                                <option value="Média">Média & Technique</option>
                                <option value="Jeunesse">Jeunesse</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold uppercase text-gray-400">Baptisé(e) ?</label>
                            <div class="flex gap-6 py-2">
                                <label><input type="radio" name="baptized" value="Oui"> Oui</label>
                                <label><input type="radio" name="baptized" value="Non" checked> Non</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-10 flex flex-col md:flex-row justify-between items-center gap-8">
                    <p class="text-xs text-gray-400 italic max-w-xs">En validant, j'accepte les principes de Three In One Ministries.</p>
                    <button type="submit" class="bg-churchDark text-white px-12 py-4 rounded-sm font-black uppercase tracking-widest hover:bg-churchOrange transition-all shadow-xl group">
                        Signer & Enregistrer <i class="fas fa-arrow-right ml-2 group-hover:translate-x-2 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if($status == "success"): ?>
    <script>
        document.getElementById('successSound').play();
        Swal.fire({
            icon: 'success',
            title: 'Engagement Réussi !',
            text: 'Bienvenue officiellement dans la famille TIOM.',
            confirmButtonColor: '#FF8C00',
            background: '#ffffff',
            customClass: { popup: 'rounded-none border-t-8 border-churchOrange' }
        });
    </script>
    <?php elseif($status == "exists"): ?>
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Déjà enregistré',
            text: 'Cet email est déjà présent dans notre registre.',
            confirmButtonColor: '#1a1a1a'
        });
    </script>
    <?php endif; ?>

</body>
</html>
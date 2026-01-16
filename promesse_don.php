<?php
require_once './config.php';

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $stmt = $pdo->prepare("INSERT INTO donation_promises (full_name, email, phone, amount, promise_date, donation_type) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['full_name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['amount'],
            $_POST['promise_date'],
            $_POST['donation_type']
        ]);
        $success = true;
    } catch (Exception $e) {
        $error = "Erreur lors de l'enregistrement.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Promesse de Don - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-6">

    <div class="max-w-xl w-full bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100">
        <div class="bg-churchDark p-10 text-center relative">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <a href="donation.php" class="absolute left-6 top-6 text-white/50 hover:text-white transition"><i class="fas fa-arrow-left"></i></a>
            <h1 class="text-2xl font-black text-white uppercase italic relative z-10">Ma <span class="text-churchOrange">Promesse</span> de don</h1>
            <p class="text-gray-400 text-[10px] uppercase font-bold tracking-widest mt-2 relative z-10">Engagez-vous pour l'œuvre de Dieu</p>
        </div>

        <form method="POST" class="p-10 space-y-5">
            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Nom Complet</label>
                <input type="text" name="full_name" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Téléphone</label>
                    <input type="tel" name="phone" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Montant prévu</label>
                    <input type="number" name="amount" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold" placeholder="BIF">
                </div>
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Date prévue du versement</label>
                <input type="date" name="promise_date" required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold">
            </div>

            <div>
                <label class="text-[10px] font-black uppercase text-gray-400 ml-2">Type de Don</label>
                <input type="text" name="donation_type" placeholder="Ex: Construction, Dîme..." required class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold">
            </div>

            <button type="submit" class="w-full bg-churchOrange text-white py-5 rounded-2xl font-black uppercase tracking-widest hover:shadow-lg transition-all shadow-orange-200">
                Confirmer ma promesse
            </button>
            
            <p class="text-[9px] text-gray-400 text-center italic mt-4">En cliquant, vous acceptez d'être contacté pour le suivi de votre engagement.</p>
        </form>
    </div>

    <?php if ($success): ?>
    <script>
        Swal.fire({
            title: 'Merci !',
            text: 'Votre promesse de don a été enregistrée avec succès. Que Dieu vous bénisse !',
            icon: 'success',
            confirmButtonColor: '#FF8C00',
            confirmButtonText: 'RETOUR À L\'ACCUEIL'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'landing.php';
            }
        });
    </script>
    <?php endif; ?>

    <?php if (isset($error)): ?>
    <script>
        Swal.fire({
            title: 'Erreur',
            text: '<?= $error ?>',
            icon: 'error',
            confirmButtonColor: '#d33'
        });
    </script>
    <?php endif; ?>

</body>
</html>
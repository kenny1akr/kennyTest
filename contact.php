<?php 
require_once './config.php'; 

$message_sent = false;
$error_message = "";

// Traitement du formulaire lors de la soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = htmlspecialchars(trim($_POST['full_name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($full_name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $subject, $message]);
            $message_sent = true;
        } catch (PDOException $e) {
            $error_message = "Une erreur est survenue lors de l'envoi du message.";
        }
    } else {
        $error_message = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Messagerie - Three In One Ministries</title>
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
</head>
<body class="bg-gray-50 text-gray-800">

    <?php include_once './assets/navbar.php'; ?>

    <?php if ($message_sent): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Message Envoyé !',
                text: 'Merci <?= $full_name ?>, nous vous répondrons dès que possible.',
                confirmButtonColor: '#FF8C00'
            });
        </script>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: '<?= $error_message ?>',
                confirmButtonColor: '#FF8C00'
            });
        </script>
    <?php endif; ?>

    <section class="relative pt-32 pb-20 bg-churchDark text-center text-white">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-5xl md:text-7xl font-black uppercase italic tracking-tighter mb-4">
                Entrez en <span class="text-churchOrange">Contact</span>
            </h1>
            <p class="text-gray-400 text-xl font-medium uppercase tracking-widest italic">
                Une question ? Un sujet de prière ? Écrivez-nous.
            </p>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16">
                
                <div class="space-y-12">
                    <div>
                        <h2 class="text-4xl font-black uppercase italic mb-8 border-l-8 border-churchOrange pl-6">Nos <span class="text-churchOrange">Coordonnées</span></h2>
                        <p class="text-gray-500 italic leading-relaxed mb-12">
                            Notre équipe est à votre disposition pour vous accompagner dans votre marche spirituelle. N'hésitez pas à nous rendre visite ou à nous appeler.
                        </p>
                    </div>

                    <div class="grid gap-8">
                        <div class="flex items-center gap-6 p-8 bg-white rounded-[2.5rem] shadow-xl hover:scale-105 transition duration-500">
                            <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-churchOrange text-2xl">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Adresse du Siège</p>
                                <p class="text-lg italic font-bold">Avenue Muka N°80 , Carama, bujumbura, BURUNDI</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 p-8 bg-white rounded-[2.5rem] shadow-xl hover:scale-105 transition duration-500">
                            <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-churchOrange text-2xl">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Téléphone & WhatsApp</p>
                                <p class="text-lg italic font-bold">+257 65 00 00 00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 md:p-16 rounded-[3rem] shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-churchOrange/10 rounded-bl-full"></div>
                    
                    <form action="" method="POST" class="space-y-6 relative z-10">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-xs font-black uppercase tracking-widest ml-2">Nom Complet *</label>
                                <input type="text" name="full_name" required class="w-full px-6 py-4 bg-gray-50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-churchOrange transition italic">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-black uppercase tracking-widest ml-2">Email *</label>
                                <input type="email" name="email" required class="w-full px-6 py-4 bg-gray-50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-churchOrange transition italic">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest ml-2">Sujet</label>
                            <input type="text" name="subject" class="w-full px-6 py-4 bg-gray-50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-churchOrange transition italic">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-black uppercase tracking-widest ml-2">Votre Message *</label>
                            <textarea name="message" rows="5" required class="w-full px-6 py-4 bg-gray-50 rounded-2xl focus:outline-none focus:ring-2 focus:ring-churchOrange transition italic"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-churchDark text-white py-5 rounded-2xl font-black uppercase tracking-[0.3em] hover:bg-churchOrange transition duration-500 shadow-xl flex items-center justify-center gap-3">
                            <i class="fas fa-paper-plane"></i> Envoyer le message
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>

</body>
</html>
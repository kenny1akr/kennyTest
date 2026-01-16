<?php
session_start();
require_once 'config.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['full_name']);
    $content = htmlspecialchars($_POST['testimony']);
    $category = $_POST['category'];
    
    $photo = "default_avatar.png";
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $upload_dir = 'uploads/testimonies/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = 'testimony_' . time() . '.' . $file_ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $photo);
    }

    try {
        $sql = "INSERT INTO testimonies (full_name, category, content, photo, status) VALUES (?, ?, ?, ?, 'pending')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $category, $content, $photo]);
        $message = "success";
    } catch (Exception $e) {
        $message = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partager mon Témoignage - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">

    <header class="bg-churchDark text-white py-12 px-6 rounded-b-[3rem] shadow-2xl text-center">
        <h1 class="text-3xl md:text-5xl font-black uppercase italic mb-4">Votre <span class="text-churchOrange">Miracle</span></h1>
        <p class="text-gray-400 text-sm max-w-md mx-auto italic font-bold">"Racontez aux autres ce que Dieu a fait pour vous."</p>
    </header>

    <main class="max-w-2xl mx-auto -mt-10 px-4 pb-20">
        <div class="bg-white rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-gray-100">
            
            <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">
                
                <div class="flex flex-col items-center mb-6">
                    <div id="imagePreviewContainer" class="hidden w-32 h-32 rounded-full border-4 border-churchOrange overflow-hidden shadow-lg mb-4">
                        <img id="imagePreview" src="#" alt="Aperçu" class="w-full h-full object-cover">
                    </div>
                    <label class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Illustration du témoignage</label>
                    <div class="w-full">
                        <label for="photoInput" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-100 border-dashed rounded-2xl cursor-pointer bg-gray-50 hover:bg-orange-50 hover:border-churchOrange transition">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-camera text-churchOrange text-xl mb-2"></i>
                                <p class="text-[9px] text-gray-400 font-bold uppercase" id="fileName">Cliquez pour choisir une photo</p>
                            </div>
                            <input type="file" name="photo" id="photoInput" class="hidden" accept="image/*" onchange="previewFile()" />
                        </label>
                    </div>
                </div>

                <div class="space-y-4">
                    <input type="text" name="full_name" required placeholder="Votre Nom Complet" 
                        class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold outline-none focus:ring-2 focus:ring-churchOrange transition">

                    <select name="category" class="w-full bg-gray-50 border-none rounded-2xl p-4 font-bold outline-none focus:ring-2 focus:ring-churchOrange">
                        <option>Guérison Divine</option>
                        <option>Percée Financière</option>
                        <option>Délivrance</option>
                        <option>Autre Action de Grâce</option>
                    </select>

                    <textarea name="testimony" rows="5" required placeholder="Décrivez votre témoignage..." 
                        class="w-full bg-gray-50 border-none rounded-2xl p-6 font-medium outline-none focus:ring-2 focus:ring-churchOrange transition"></textarea>
                </div>

                <button type="submit" class="w-full bg-churchDark text-white py-5 rounded-2xl font-black uppercase italic tracking-widest hover:bg-churchOrange transition-all shadow-lg flex items-center justify-center gap-3">
                    Envoyer le témoignage <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </main>

    <script>
        // Fonction de Preview de l'image
        function previewFile() {
            const preview = document.getElementById('imagePreview');
            const container = document.getElementById('imagePreviewContainer');
            const file = document.getElementById('photoInput').files[0];
            const fileNameLabel = document.getElementById('fileName');
            const reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
                container.classList.remove('hidden'); // Affiche le cercle d'aperçu
                fileNameLabel.innerText = "Photo sélectionnée : " + file.name;
            }

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = "";
                container.classList.add('hidden');
            }
        }

        // Alertes de succès/erreur
        <?php if ($message === "success"): ?>
            Swal.fire({
                icon: 'success',
                title: 'Gloire à Dieu !',
                text: 'Votre témoignage a été reçu.',
                confirmButtonColor: '#FF8C00',
                customClass: { popup: 'rounded-[2rem]' }
            });
        <?php elseif ($message === "error"): ?>
            Swal.fire({ icon: 'error', title: 'Erreur', text: 'Veuillez réessayer.' });
        <?php endif; ?>
    </script>

</body>
</html>
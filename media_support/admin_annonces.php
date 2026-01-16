<?php
session_start();
require_once '../config.php'; 

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$status = isset($_GET['status']) ? $_GET['status'] : "";

// --- LOGIQUE ENREGISTREMENT ---
if (isset($_POST['save_post'])) {
    $id = $_POST['news_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = "Administration";

    $image_path = $_POST['existing_image'] ?? '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/news/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = "post_" . time() . "." . $file_ext;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
            $image_path = "uploads/news/" . $file_name;
        }
    }

    if (empty($id)) {
        $stmt = $pdo->prepare("INSERT INTO news (title, content, image_blob, author, published_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$title, $content, $image_path, $author]);
        $status = "success_add";
    } else {
        $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, image_blob = ? WHERE id = ?");
        $stmt->execute([$title, $content, $image_path, $id]);
        $status = "success_update";
    }
    header("Location: admin_annonces.php?status=$status");
    exit;
}

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_annonces.php?status=success_delete");
    exit;
}

$all_news = $pdo->query("SELECT * FROM news ORDER BY published_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Flux avec Preview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="bg-gray-100 flex min-h-screen">

    <main class="flex-1 p-6 md:p-12">
        <div class="max-w-4xl mx-auto">
            
            <div class="flex justify-between items-center mb-10">
                <h1 class="text-3xl font-black text-churchDark uppercase italic">Gestion du <span class="text-churchOrange">Flux</span></h1>
                <button onclick="openModal()" class="bg-churchDark text-white px-6 py-3 rounded-2xl font-black uppercase italic text-[10px] hover:bg-churchOrange transition">
                    + Nouveau Post
                </button>
            </div>

            <div class="grid gap-6">
                <?php foreach($all_news as $n): ?>
                <div class="bg-white rounded-[2rem] p-4 shadow-sm border border-gray-100 flex items-center gap-6">
                    <div class="w-24 h-24 bg-gray-50 rounded-2xl overflow-hidden flex-shrink-0 group relative">
                        <?php if($n['image_blob']): ?>
                            <img src="../<?= $n['image_blob'] ?>" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                <i class="fas fa-search-plus text-white"></i>
                            </div>
                        <?php else: ?>
                            <i class="fas fa-image text-gray-200 text-2xl"></i>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="font-black text-churchDark uppercase italic text-sm"><?= htmlspecialchars($n['title']) ?></h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase"><?= date('d/m/Y', strtotime($n['published_at'])) ?></p>
                    </div>

                    <div class="flex gap-2">
                        <button onclick='editPost(<?= json_encode($n) ?>)' class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition"><i class="fas fa-edit"></i></button>
                        <button onclick="confirmDel(<?= $n['id'] ?>)" class="w-10 h-10 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <div id="postModal" class="fixed inset-0 bg-churchDark/90 backdrop-blur-sm hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-xl rounded-[2.5rem] p-8 shadow-2xl overflow-y-auto max-h-[95vh]">
            <h2 class="text-2xl font-black uppercase italic mb-6">Édition <span class="text-churchOrange">Média</span></h2>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="news_id" id="p_id">
                <input type="hidden" name="existing_image" id="p_existing_img">

                <div id="imagePreviewContainer" class="w-full h-48 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 overflow-hidden relative mb-4">
                    <img id="previewImg" src="#" class="w-full h-full object-cover hidden">
                    <div id="previewPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-300">
                        <i class="fas fa-cloud-upload-alt text-4xl mb-2"></i>
                        <span class="text-[10px] font-black uppercase">Aucun visuel sélectionné</span>
                    </div>
                </div>

                <input type="text" name="title" id="p_title" placeholder="Titre" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm">
                <textarea name="content" id="p_content" rows="3" placeholder="Contenu" required class="w-full p-4 bg-gray-50 border-none rounded-2xl font-bold italic text-sm"></textarea>

                <div class="relative">
                    <input type="file" name="image" id="imageInput" accept="image/*" class="hidden">
                    <button type="button" onclick="document.getElementById('imageInput').click()" class="w-full bg-gray-100 text-gray-600 py-3 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-gray-200 transition">
                        Choisir une image
                    </button>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 font-black uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" name="save_post" class="flex-2 bg-churchDark text-white px-10 py-4 rounded-2xl font-black uppercase italic text-[10px] tracking-widest hover:bg-churchOrange transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const previewImg = document.getElementById('previewImg');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const imageInput = document.getElementById('imageInput');

        // Fonction pour afficher l'aperçu du fichier choisi
        imageInput.onchange = evt => {
            const [file] = imageInput.files;
            if (file) {
                previewImg.src = URL.createObjectURL(file);
                previewImg.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
            }
        }

        function openModal() {
            document.getElementById('p_id').value = "";
            document.getElementById('p_title').value = "";
            document.getElementById('p_content').value = "";
            document.getElementById('p_existing_img').value = "";
            previewImg.classList.add('hidden');
            previewPlaceholder.classList.remove('hidden');
            document.getElementById('postModal').classList.remove('hidden');
        }

        function editPost(d) {
            document.getElementById('p_id').value = d.id;
            document.getElementById('p_title').value = d.title;
            document.getElementById('p_content').value = d.content;
            document.getElementById('p_existing_img').value = d.image_blob;
            
            if(d.image_blob) {
                previewImg.src = "../" + d.image_blob;
                previewImg.classList.remove('hidden');
                previewPlaceholder.classList.add('hidden');
            } else {
                previewImg.classList.add('hidden');
                previewPlaceholder.classList.remove('hidden');
            }
            document.getElementById('postModal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('postModal').classList.add('hidden'); }

        function confirmDel(id) {
            Swal.fire({ title: 'Supprimer ?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#FF8C00' })
            .then((r) => { if(r.isConfirmed) window.location.href = "admin_annonces.php?del=" + id; });
        }
    </script>
</body>
</html>
<?php
session_start();
require_once '../config.php'; 

// Protection Admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$status = $_GET['status'] ?? "";

// --- LOGIQUE ENREGISTREMENT ---
if (isset($_POST['save_article'])) {
    $id = $_POST['article_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author = !empty($_POST['author']) ? $_POST['author'] : "Service de Presse";
    
    $image_path = $_POST['existing_image'] ?? "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/news/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = "art_" . time() . "." . pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $file_name)) {
            $image_path = "uploads/news/" . $file_name;
        }
    }

    try {
        if (empty($id)) {
            $sql = "INSERT INTO church_news (title, content, author, image_blob, published_at) VALUES (?, ?, ?, ?, NOW())";
            $pdo->prepare($sql)->execute([$title, $content, $author, $image_path]);
        } else {
            $sql = "UPDATE church_news SET title=?, content=?, author=?, image_blob=? WHERE id=?";
            $pdo->prepare($sql)->execute([$title, $content, $author, $image_path, $id]);
        }
        header("Location: admin_news.php?status=success");
    } catch (PDOException $e) {
        header("Location: admin_news.php?status=error");
    }
    exit;
}

if (isset($_GET['del'])) {
    $pdo->prepare("DELETE FROM church_news WHERE id = ?")->execute([$_GET['del']]);
    header("Location: admin_news.php?status=deleted");
    exit;
}

$articles = $pdo->query("SELECT * FROM church_news ORDER BY published_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rédaction Moderne - TIOM News</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Design Quadrillé */
        .grid-pattern {
            background-color: #f9fafb;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 24px 24px; /* Taille du quadrillage */
        }
        .modern-shadow { box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .input-focus:focus { outline: none; border-bottom: 3px solid #FF8C00; }
    </style>
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
</head>
<body class="grid-pattern min-h-screen font-sans">

    <main class="max-w-6xl mx-auto p-6 md:p-12">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-6">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-churchOrange mb-2 block">Plateforme de Rédaction</span>
                <h1 class="text-6xl font-black text-churchDark uppercase italic tracking-tighter">Church <span class="text-churchOrange">News</span></h1>
            </div>
            <button onclick="openModal()" class="bg-churchDark text-white px-10 py-5 rounded-full font-black uppercase italic text-xs hover:bg-churchOrange transition-all transform hover:-translate-y-1 shadow-2xl">
                + Nouvel Article
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach($articles as $a): ?>
            <div class="bg-white/80 backdrop-blur-md p-8 rounded-[3rem] border border-white shadow-sm hover:shadow-xl transition-all flex gap-6 items-center">
                <div class="w-24 h-24 rounded-[1.5rem] bg-gray-200 overflow-hidden flex-shrink-0">
                    <img src="../<?= $a['image_blob'] ?>" class="w-full h-full object-cover">
                </div>
                <div class="flex-grow">
                    <h3 class="font-black text-churchDark uppercase italic text-sm line-clamp-1"><?= htmlspecialchars($a['title']) ?></h3>
                    <p class="text-[9px] font-bold text-gray-400 uppercase mt-1 tracking-widest"><?= date('d.m.Y', strtotime($a['published_at'])) ?> • BY <?= htmlspecialchars($a['author']) ?></p>
                    <div class="flex gap-4 mt-3">
                        <button onclick='editArticle(<?= json_encode($a, JSON_HEX_APOS) ?>)' class="text-[10px] font-black uppercase text-blue-500 hover:text-blue-700">Modifier</button>
                        <button onclick="confirmDel(<?= $a['id'] ?>)" class="text-[10px] font-black uppercase text-red-400 hover:text-red-600">Supprimer</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="newsModal" class="fixed inset-0 bg-churchDark/40 backdrop-blur-xl hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-4xl rounded-[4rem] overflow-hidden modern-shadow flex flex-col md:flex-row h-[90vh] md:h-auto">
            
            <div class="hidden md:flex md:w-1/3 bg-churchDark p-12 flex-col justify-between text-white relative overflow-hidden">
                <div class="z-10">
                    <i class="fas fa-feather-alt text-4xl text-churchOrange mb-6"></i>
                    <h2 class="text-4xl font-black uppercase italic leading-none tracking-tighter">Écrire l'histoire du <span class="text-churchOrange">Ministère</span></h2>
                </div>
                <div class="text-[9px] font-bold uppercase tracking-[0.3em] opacity-40 z-10">TIOM Press Center © 2026</div>
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
            </div>

            <div class="flex-grow p-8 md:p-12 relative overflow-y-auto">
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: linear-gradient(#000 1.1px, transparent 1.1px), linear-gradient(90deg, #000 1.1px, transparent 1.1px); background-size: 30px 30px;"></div>

                <form method="POST" enctype="multipart/form-data" class="relative z-10 space-y-8">
                    <input type="hidden" name="article_id" id="a_id">
                    <input type="hidden" name="existing_image" id="a_existing_img">

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-churchOrange">Titre Principal</label>
                        <input type="text" name="title" id="a_title" required class="w-full bg-transparent border-b-2 border-gray-100 py-4 text-3xl font-black uppercase italic input-focus placeholder:text-gray-200" placeholder="LE TITRE DE L'ARTICLE...">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Auteur de la News</label>
                            <input type="text" name="author" id="a_author" class="w-full bg-transparent border-b-2 border-gray-100 py-3 font-bold italic text-sm input-focus" placeholder="Ex: Révérend Pasteur">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Image de couverture</label>
                            <input type="file" name="image" class="w-full text-[10px] font-black text-gray-400 mt-2">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Corps de l'article</label>
                        <textarea name="content" id="a_content" rows="6" required class="w-full bg-transparent border-2 border-gray-50 rounded-[2rem] p-6 mt-3 font-medium text-gray-600 text-sm italic leading-relaxed focus:bg-orange-50/30 transition-all outline-none" placeholder="Rédigez ici votre article..."></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-6">
                        <button type="button" onclick="closeModal()" class="text-[10px] font-black uppercase tracking-widest text-gray-300 hover:text-red-500 transition">Fermer</button>
                        <button type="submit" name="save_article" class="bg-churchOrange text-white px-10 py-5 rounded-2xl font-black uppercase italic text-xs shadow-xl hover:scale-105 transition-transform">
                            Publier maintenant
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const status = "<?= $status ?>";
        if(status === 'success') Swal.fire({ icon: 'success', title: 'Article Enregistré', showConfirmButton: false, timer: 2000, background: '#fff', color: '#1a1a1a' });

        function openModal() {
            document.getElementById('a_id').value = "";
            document.getElementById('a_title').value = "";
            document.getElementById('a_author').value = "";
            document.getElementById('a_content').value = "";
            document.getElementById('a_existing_img').value = "";
            document.getElementById('newsModal').classList.remove('hidden');
        }

        function editArticle(data) {
            document.getElementById('a_id').value = data.id;
            document.getElementById('a_title').value = data.title;
            document.getElementById('a_author').value = data.author;
            document.getElementById('a_content').value = data.content;
            document.getElementById('a_existing_img').value = data.image_blob;
            document.getElementById('newsModal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('newsModal').classList.add('hidden'); }

        function confirmDel(id) {
            Swal.fire({
                title: 'Supprimer ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#1a1a1a',
                cancelButtonColor: '#FF8C00',
                confirmButtonText: 'Oui'
            }).then((r) => { if(r.isConfirmed) window.location.href = "admin_news.php?del=" + id; });
        }
    </script>
</body>
</html>
<?php
session_start();
require_once '../config.php';
$archives = $pdo->query("SELECT * FROM archives ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Archives - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 p-6">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <div class="flex items-center gap-4">
                <a href="admin_dashboard.php" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow hover:text-orange-500"><i class="fas fa-arrow-left"></i></a>
                <h1 class="text-3xl font-black uppercase italic text-gray-800">Gestion <span class="text-orange-500">Souvenirs</span></h1>
            </div>
            <button onclick="openModal()" class="bg-black text-white px-6 py-3 rounded-xl font-bold uppercase text-xs shadow-lg">+ Nouvel Album</button>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach($archives as $a): ?>
            <div class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-gray-100">
                <h3 class="font-black uppercase italic text-sm mb-4"><?= htmlspecialchars($a['title']) ?></h3>
                <div class="flex justify-end gap-2 border-t pt-4">
                    <button onclick='editArchive(<?= json_encode($a) ?>)' class="text-blue-500 p-2 bg-blue-50 rounded-lg hover:bg-blue-500 hover:text-white transition"><i class="fas fa-edit"></i></button>
                    <button onclick="deleteArchive(<?= $a['id'] ?>)" class="text-red-500 p-2 bg-red-50 rounded-lg hover:bg-red-500 hover:text-white transition"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="modal" class="fixed inset-0 bg-black/90 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] p-8 overflow-y-auto max-h-[90vh]">
            <form id="uploadForm" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="archive_id" id="a_id">
                <h2 id="modalTitle" class="text-2xl font-black uppercase italic">Détails <span class="text-orange-500">Album</span></h2>
                
                <input type="text" name="title" id="a_title" placeholder="Titre de l'album" class="w-full p-4 bg-gray-50 rounded-xl border-none font-bold" required>
                <input type="text" name="pastor_name" id="a_pastor_name" placeholder="Nom du Pasteur / Responsable" class="w-full p-4 bg-gray-50 rounded-xl border-none font-bold" required>
                <textarea name="summary" id="a_summary" placeholder="Résumé de l'activité..." class="w-full p-4 bg-gray-50 rounded-xl border-none h-24 italic font-medium"></textarea>
                
                <div class="p-6 border-2 border-dashed rounded-2xl bg-gray-50 text-center relative">
                    <input type="file" name="images[]" id="imgInput" multiple accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                    <i class="fas fa-images text-3xl text-gray-300 mb-2"></i>
                    <p class="text-[10px] font-bold text-gray-400 uppercase">Ajouter des photos (Max 10)</p>
                    <div id="preview" class="grid grid-cols-5 gap-2 mt-4"></div>
                </div>

                <div id="progressArea" class="hidden space-y-2">
                    <div class="flex justify-between text-[10px] font-bold uppercase"><span class="text-orange-500">Envoi en cours...</span><span id="percentText">0%</span></div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden"><div id="progressBar" class="h-full bg-orange-500 transition-all duration-300" style="width: 0%"></div></div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 font-bold uppercase text-[10px] text-gray-400">Annuler</button>
                    <button type="submit" id="saveBtn" class="flex-2 bg-black text-white px-8 py-4 rounded-xl font-black italic text-xs uppercase hover:bg-orange-500 transition">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/2000/2000-preview.mp3"></audio>

    <script>

function deleteArchive(id) {
    Swal.fire({
        title: 'Supprimer cet album ?',
        text: "Toutes les photos associées seront définitivement perdues !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#1a1a1a',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Envoi de la requête de suppression
            fetch('process_archive.php?delete_id=' + id)
            .then(response => response.text())
            .then(data => {
                if (data.trim() === "deleted") {
                    Swal.fire(
                        'Supprimé !',
                        'L\'archive a été retirée avec succès.',
                        'success'
                    ).then(() => location.reload());
                } else {
                    Swal.fire('Erreur', 'Impossible de supprimer l\'archive.', 'error');
                }
            });
        }
    });
}
        function openModal() {
            document.getElementById('uploadForm').reset();
            document.getElementById('a_id').value = "";
            document.getElementById('preview').innerHTML = "";
            document.getElementById('modal').classList.remove('hidden');
        }

        function editArchive(data) {
            document.getElementById('a_id').value = data.id;
            document.getElementById('a_title').value = data.title;
            document.getElementById('a_pastor_name').value = data.pastor_name; // Correction ici
            document.getElementById('a_summary').value = data.summary;
            document.getElementById('modal').classList.remove('hidden');
        }

        function closeModal() { document.getElementById('modal').classList.add('hidden'); }

        // Preview images (limit 10)
        document.getElementById('imgInput').onchange = function(e) {
            const preview = document.getElementById('preview');
            preview.innerHTML = '';
            Array.from(e.target.files).slice(0, 10).forEach(file => {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.innerHTML += `<div class="h-10 rounded border overflow-hidden"><img src="${ev.target.result}" class="w-full h-full object-cover"></div>`;
                };
                reader.readAsDataURL(file);
            });
        };

        // Envoi AJAX avec SweetAlert et Son
        document.getElementById('uploadForm').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const xhr = new XMLHttpRequest();
            const btn = document.getElementById('saveBtn');
            const prog = document.getElementById('progressArea');

            btn.disabled = true;
            prog.classList.remove('hidden');

            xhr.upload.onprogress = (e) => {
                if(e.lengthComputable) {
                    const p = Math.round((e.loaded / e.total) * 100);
                    document.getElementById('progressBar').style.width = p + '%';
                    document.getElementById('percentText').innerText = p + '%';
                }
            };

            xhr.onload = function() {
                // On nettoie la réponse PHP des éventuels warnings (comme sur vos captures)
                const response = xhr.responseText.trim();
                if(response.includes("success")) {
                    document.getElementById('successSound').play();
                    Swal.fire({ icon: 'success', title: 'Réussi !', text: 'Album enregistré avec succès.', confirmButtonColor: '#FF8C00' })
                    .then(() => location.reload());
                } else {
                    Swal.fire('Erreur', 'Vérifiez les champs ou la taille des photos.', 'error');
                    btn.disabled = false;
                }
            };

            xhr.open('POST', 'process_archive.php');
            xhr.send(formData);
        };
    </script>
</body>
</html>
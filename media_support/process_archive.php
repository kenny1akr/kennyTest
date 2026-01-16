<?php
require_once '../config.php';

// Désactiver l'affichage des erreurs pour éviter de polluer la réponse AJAX
error_reporting(0);
ini_set('display_errors', 0);


// --- LOGIQUE DE SUPPRESSION ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    try {
        // 1. On récupère les chemins des images pour les supprimer du serveur (optionnel mais propre)
        $stmtImg = $pdo->prepare("SELECT image_path FROM archive_images WHERE archive_id = ?");
        $stmtImg->execute([$id]);
        $images = $stmtImg->fetchAll();
        
        foreach ($images as $img) {
            if (file_exists("../" . $img['image_path'])) {
                unlink("../" . $img['image_path']);
            }
        }

        // 2. Suppression dans la base de données (la table archive_images suivra si ON DELETE CASCADE est activé)
        $stmt = $pdo->prepare("DELETE FROM archives WHERE id = ?");
        $stmt->execute([$id]);

        echo "deleted";
    } catch (Exception $e) {
        echo "error";
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['archive_id'] ?? null;
    $title = $_POST['title'] ?? '';
    $summary = $_POST['summary'] ?? '';
    $pastor = $_POST['pastor_name'] ?? '';

    if (empty($title) || empty($pastor)) {
        echo "Erreur : Champs obligatoires manquants.";
        exit;
    }

    try {
        if (empty($id)) {
            $stmt = $pdo->prepare("INSERT INTO archives (title, summary, pastor_name) VALUES (?, ?, ?)");
            $stmt->execute([$title, $summary, $pastor]);
            $archive_id = $pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare("UPDATE archives SET title = ?, summary = ?, pastor_name = ? WHERE id = ?");
            $stmt->execute([$title, $summary, $pastor, $id]);
            $archive_id = $id;
        }

        // Multi-upload
        if (!empty($_FILES['images']['name'][0])) {
            $dir = "../uploads/archives/";
            if (!is_dir($dir)) mkdir($dir, 0777, true);

            foreach ($_FILES['images']['tmp_name'] as $k => $tmp) {
                if ($k >= 10) break; // Limite stricte
                $name = uniqid("img_") . "_" . $_FILES['images']['name'][$k];
                if (move_uploaded_file($tmp, $dir . $name)) {
                    $path = "uploads/archives/" . $name;
                    $pdo->prepare("INSERT INTO archive_images (archive_id, image_path) VALUES (?, ?)")
                        ->execute([$archive_id, $path]);
                }
            }
        }
        echo "success";
    } catch (Exception $e) {
        echo "Erreur base de données";
    }
}
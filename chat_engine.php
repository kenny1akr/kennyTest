<?php
require_once './config.php';

// Action : Récupérer les messages
if (isset($_GET['action']) && $_GET['action'] == 'fetch') {
    $stmt = $pdo->query("SELECT * FROM public_chat ORDER BY created_at ASC LIMIT 100");
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<div class="mb-4">';
        echo '  <div class="inline-block bg-white p-4 rounded-2xl shadow-sm border border-gray-100 max-w-[90%]">';
        echo '    <p class="text-[10px] font-black uppercase text-churchOrange mb-1">' . htmlspecialchars($row['user_name']) . '</p>';
        echo '    <p class="text-sm text-gray-700">' . htmlspecialchars($row['message']) . '</p>';
        echo '    <p class="text-[8px] mt-1 text-gray-400 text-right">' . date('H:i', strtotime($row['created_at'])) . '</p>';
        echo '  </div>';
        echo '</div>';
    }
}

// Action : Envoyer un message
if (isset($_GET['action']) && $_GET['action'] == 'send') {
    $name = htmlspecialchars($_POST['user_name']);
    $msg = htmlspecialchars($_POST['message']);
    
    if (!empty($name) && !empty($msg)) {
        $stmt = $pdo->prepare("INSERT INTO public_chat (user_name, message) VALUES (?, ?)");
        $stmt->execute([$name, $msg]);
    }
}
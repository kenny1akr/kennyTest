<?php
require_once './config.php';

function getDeviceType($userAgent) {
    if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $userAgent)) return 'Tablette';
    if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', $userAgent)) return 'Mobile';
    return 'Ordinateur';
}

$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$device = getDeviceType($userAgent);
$today = date('Y-m-d');
$time = date('H:i:s');

// Optionnel : Éviter de compter la même IP plusieurs fois par jour
$check = $pdo->prepare("SELECT id FROM site_visits WHERE ip_address = ? AND visit_date = ?");
$check->execute([$ip, $today]);

if (!$check->fetch()) {
    $stmt = $pdo->prepare("INSERT INTO site_visits (ip_address, user_agent, device_type, visit_date, visit_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$ip, $userAgent, $device, $today, $time]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Three In One Ministries - Chargement</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background-color: #f4f4f4;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .loader-container {
        text-align: center;
        width: 300px;
    }

    .logo-wrapper {
        margin-bottom: 30px;
        animation: pulse 2s infinite ease-in-out;
    }

    .church-logo {
        width: 180px; /* Ajustez selon vos besoins */
        height: auto;
    }

    /* Animation douce sur le logo */
    @keyframes pulse {
        0% { transform: scale(1); opacity: 0.9; }
        50% { transform: scale(1.05); opacity: 1; }
        100% { transform: scale(1); opacity: 0.9; }
    }

    /* Conteneur de la barre */
    .progress-container {
        width: 100%;
        height: 8px;
        background-color: #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    }

    /* La barre qui se remplit */
    .progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #ff8c00, #ff4500);
        border-radius: 10px;
        transition: width 0.1s linear;
    }

    .loading-text {
        margin-top: 15px;
        color: #555;
        font-size: 14px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
</style>
</head>
<body>

    <div class="loader-container">
        <div class="logo-wrapper">
            <img src="../simple_church_website/logo.png" alt="Logo Three In One Ministries" class="church-logo">
        </div>

        <div class="progress-container">
            <div class="progress-bar" id="progress-bar"></div>
        </div>
        
        <p class="loading-text">Chargement en cours... <span id="percent">0%</span></p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
        const progressBar = document.getElementById("progress-bar");
        const percentText = document.getElementById("percent");
        let width = 0;

        // Simulation du temps de chargement (ex: 3 secondes)
        const loadingDuration = 3000; 
        const intervalTime = 30; // Mise à jour toutes les 30ms
        const step = 100 / (loadingDuration / intervalTime);

        const updateLoader = setInterval(() => {
            if (width >= 100) {
                clearInterval(updateLoader);
                
                // Redirection vers la landing page après 500ms une fois fini
                setTimeout(() => {
                    window.location.href = "landing.php"; 
                }, 500);
            } else {
                width += step;
                if (width > 100) width = 100;
                
                progressBar.style.width = width + "%";
                percentText.innerText = Math.floor(width) + "%";
            }
        }, intervalTime);
    });
    </script>
</body>
</html>
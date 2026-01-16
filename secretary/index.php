<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chargement - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00' } } } }</script>
</head>
<body class="bg-white h-screen flex flex-col items-center justify-center p-6">

    <div class="text-center">
        <div class="relative mb-8">
            <div class="w-24 h-24 border-4 border-gray-100 border-t-churchOrange rounded-full animate-spin"></div>
            <i class="fas fa-cross absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-churchOrange text-2xl"></i>
        </div>
        
        <h1 class="text-2xl font-black italic uppercase tracking-tighter">Système <span class="text-churchOrange">Financier</span></h1>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.4em] mt-2">Initialisation en cours...</p>

        <div class="w-48 h-1 bg-gray-100 rounded-full mt-8 overflow-hidden mx-auto">
            <div id="bar" class="h-full bg-churchOrange transition-all duration-300" style="width: 0%"></div>
        </div>
    </div>

    <script>
        let width = 0;
        const bar = document.getElementById('bar');
        const interval = setInterval(() => {
            width += Math.random() * 30;
            if (width >= 100) {
                width = 100;
                clearInterval(interval);
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 500);
            }
            bar.style.width = width + '%';
        }, 400);
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
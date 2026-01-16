<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre générosité - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        churchOrange: '#FF8C00',
                        churchDark: '#1a1a1a',
                    },
                    animation: {
                        'bounce-slow': 'bounce 3s infinite',
                    }
                }
            }
        }
    </script>
    <style>
        .confetti-bg {
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
        }
        .step-card:hover .step-number {
            transform: scale(1.2) rotate(10deg);
            background-color: #FF8C00;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <div class="relative overflow-hidden bg-churchDark py-20 px-4 text-center text-white">
        <div class="absolute inset-0 opacity-10 confetti-bg"></div>
        
        <div class="relative z-10 max-w-3xl mx-auto">
            <div class="flex justify-center mb-6">
                <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_touohxv0.json"  background="transparent"  speed="1"  style="width: 200px; height: 200px;"  loop  autoplay></lottie-player>
            </div>

            <h1 class="text-5xl md:text-7xl font-black uppercase italic tracking-tighter mb-4">
                MERCI <span class="text-churchOrange text-stroke-white">INFINIMENT</span>
            </h1>
            <p class="text-xl text-gray-400 font-medium italic mb-8">
                Votre don est une semence qui transformera des vies à travers le monde.
            </p>
            
            <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-6 py-3 rounded-full backdrop-blur-md">
                <i class="fas fa-shield-alt text-churchOrange"></i>
                <span class="text-xs font-bold uppercase tracking-widest">Transaction sécurisée & confirmée</span>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 -mt-16 relative z-20 pb-20">
        <div class="grid md:grid-cols-3 gap-8">
            
            <div class="step-card bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100 transition-all duration-500 hover:-translate-y-2">
                <div class="step-number w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center font-black text-churchDark mb-6 transition-all duration-500">01</div>
                <h3 class="text-xl font-black uppercase italic mb-3">Reçu de Don</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Un reçu électronique a été envoyé à votre adresse email. Gardez-le précieusement pour votre comptabilité.
                </p>
                <a href="#" class="text-churchOrange font-black text-[10px] uppercase tracking-widest flex items-center gap-2">
                    Vérifier mes mails <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="step-card bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100 transition-all duration-500 hover:-translate-y-2">
                <div class="step-number w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center font-black text-churchDark mb-6 transition-all duration-500">02</div>
                <h3 class="text-xl font-black uppercase italic mb-3">Impact Social</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Votre contribution finance directement nos programmes d'aide alimentaire et l'évangélisation numérique.
                </p>
                <a href="archives.php" class="text-churchOrange font-black text-[10px] uppercase tracking-widest flex items-center gap-2">
                    Voir nos actions <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="step-card bg-white p-8 rounded-[2.5rem] shadow-xl border border-gray-100 transition-all duration-500 hover:-translate-y-2">
                <div class="step-number w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center font-black text-churchDark mb-6 transition-all duration-500">03</div>
                <h3 class="text-xl font-black uppercase italic mb-3">Restez Connecté</h3>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Rejoignez notre communauté sur les réseaux sociaux pour suivre l'évolution des projets que vous soutenez.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="text-churchDark hover:text-churchOrange transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-churchDark hover:text-churchOrange transition"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-churchDark hover:text-churchOrange transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

        </div>

        <div class="mt-20 text-center">
            <p class="text-gray-400 font-bold uppercase text-[10px] tracking-[0.4em] mb-6">Que Dieu vous bénisse abondamment</p>
            <div class="flex flex-col md:flex-row justify-center gap-4">
                <a href="index.php" class="bg-churchDark text-white px-10 py-4 rounded-full font-black uppercase italic text-sm hover:bg-churchOrange transition shadow-2xl">
                    Retour à l'accueil
                </a>
                <a href="contact.php" class="bg-white text-churchDark border border-gray-200 px-10 py-4 rounded-full font-black uppercase italic text-sm hover:bg-gray-50 transition">
                    Besoin d'aide ?
                </a>
            </div>
            
            <div class="mt-16 flex items-center justify-center gap-4 opacity-20">
                <img src="logo.png" class="h-8 grayscale">
                <span class="h-4 w-[1px] bg-gray-400"></span>
                <p class="text-[9px] font-black uppercase tracking-widest">Three In One Ministries Tech</p>
            </div>
        </div>
    </div>

</body>
</html>
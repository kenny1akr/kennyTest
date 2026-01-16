<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Départements - Three In One Ministries</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
    <style>
        .dept-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dept-card:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <?php include './assets/navbar.php'; ?>

    <section class="relative pt-32 pb-20 bg-churchDark overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&q=80" class="w-full h-full object-cover">
        </div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <span class="inline-block bg-churchOrange text-white px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-4">Service & Engagement</span>
            <h1 class="text-5xl md:text-7xl font-black text-white uppercase italic mb-6">Nos <span class="text-churchOrange">Départements</span></h1>
            <p class="text-gray-400 text-xl max-w-2xl mx-auto italic">Chaque talent est une pierre apportée à l'édification du Royaume. Trouvez votre place parmi nous.</p>
        </div>
    </section>

    <section class="py-24">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 group dept-card bg-white rounded-[3rem] overflow-hidden shadow-xl border border-gray-100 flex flex-col md:flex-row">
                    <div class="md:w-1/2 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1514525253361-bee8a187499b?auto=format&fit=crop&q=80" class="h-full w-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-churchOrange/20 mix-blend-multiply"></div>
                    </div>
                    <div class="md:w-1/2 p-10 flex flex-col justify-center">
                        <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-churchOrange mb-6"><i class="fas fa-music text-xl"></i></div>
                        <h3 class="text-2xl font-black text-churchDark uppercase italic mb-4">Louange & Adoration</h3>
                        <p class="text-gray-500 italic mb-6 text-sm">Conduire la communauté dans une atmosphère prophétique par le chant et l'excellence musicale.</p>
                        <a href="#" class="text-churchOrange font-black text-xs uppercase tracking-widest">Rejoindre le groupe <i class="fas fa-chevron-right ml-2"></i></a>
                    </div>
                </div>

                <div class="group dept-card bg-churchDark rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden">
                    <i class="fas fa-fire absolute -right-4 -bottom-4 text-9xl opacity-10"></i>
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-churchOrange mb-6"><i class="fas fa-pray text-xl"></i></div>
                    <h3 class="text-2xl font-black uppercase italic mb-4">Intercession</h3>
                    <p class="text-gray-400 italic text-sm mb-8">Le moteur spirituel de l'église. Prière, jeûne et combat spirituel pour les âmes.</p>
                    <span class="text-xs font-bold text-churchOrange uppercase">Sentinelles de la foi</span>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-churchOrange mb-6"><i class="fas fa-bolt text-xl"></i></div>
                    <h3 class="text-2xl font-black text-churchDark uppercase italic mb-4">Jeunesse</h3>
                    <p class="text-gray-500 italic text-sm mb-6">Dynamiser la nouvelle génération à travers des programmes impactants et bibliques.</p>
                    <div class="pt-6 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-[10px] font-black text-gray-400 uppercase">Génération Impact</span>
                        <i class="fas fa-arrow-right text-churchOrange"></i>
                    </div>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6"><i class="fas fa-camera text-xl"></i></div>
                    <h3 class="text-2xl font-black text-churchDark uppercase italic mb-4">Media</h3>
                    <p class="text-gray-500 italic text-sm mb-6">Diffusion numérique, audiovisuel et réseaux sociaux pour propager l'Évangile au monde.</p>
                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">Technologie au service de Dieu</span>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600 mb-6"><i class="fas fa-child text-xl"></i></div>
                    <h3 class="text-2xl font-black text-churchDark uppercase italic mb-4">Sunday School</h3>
                    <p class="text-gray-500 italic text-sm mb-6">L'éducation biblique de nos enfants (ECODIM) dans un environnement joyeux.</p>
                    <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Bâtir l'avenir</span>
                </div>

                <div class="lg:col-span-2 grid md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-br from-churchOrange to-orange-600 p-10 rounded-[3rem] text-white shadow-lg">
                        <h4 class="text-xl font-black uppercase italic mb-2">Département des Papas</h4>
                        <p class="text-white/80 text-sm italic mb-4">Former des modèles, des prêtres dans leurs foyers et des piliers dans l'église.</p>
                        <i class="fas fa-user-shield text-4xl opacity-30"></i>
                    </div>
                    <div class="bg-white border-2 border-churchOrange p-10 rounded-[3rem] shadow-lg">
                        <h4 class="text-xl font-black text-churchDark uppercase italic mb-2">Département des Mamans</h4>
                        <p class="text-gray-500 text-sm italic mb-4">Femmes de prière, d'honneur et de vertu. Unies pour la famille et le ministère.</p>
                        <i class="fas fa-heart text-4xl text-churchOrange opacity-30"></i>
                    </div>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-churchDark mb-6"><i class="fas fa-tools text-xl"></i></div>
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-2">Technique</h3>
                    <p class="text-gray-500 italic text-xs mb-4">Sonorisation, maintenance et logistique technique des cultes.</p>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center text-yellow-600 mb-6"><i class="fas fa-coins text-xl"></i></div>
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-2">Finance</h3>
                    <p class="text-gray-500 italic text-xs mb-4">Gestion transparente et intègre des ressources du ministère.</p>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600 mb-6"><i class="fas fa-user-check text-xl"></i></div>
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-2">Protocole</h3>
                    <p class="text-gray-500 italic text-xs mb-4">Accueil, ordre et service des dignitaires et des fidèles.</p>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 mb-6"><i class="fas fa-calendar-check text-xl"></i></div>
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-2">Organisation</h3>
                    <p class="text-gray-500 italic text-xs mb-4">Planification et coordination de tous les grands événements.</p>
                </div>

                <div class="group dept-card bg-white rounded-[3rem] p-10 shadow-xl border border-gray-100">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 mb-6"><i class="fas fa-language text-xl"></i></div>
                    <h3 class="text-xl font-black text-churchDark uppercase italic mb-2">Interpretation</h3>
                    <p class="text-gray-500 italic text-xs mb-4">Briser les barrières linguistiques pour que tous reçoivent la Parole.</p>
                </div>

                <div class="group dept-card bg-churchOrange rounded-[3rem] p-10 text-white shadow-xl">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-white mb-6"><i class="fas fa-bullhorn text-xl"></i></div>
                    <h3 class="text-xl font-black uppercase italic mb-2">Evangelisation</h3>
                    <p class="text-white/80 italic text-xs mb-4">Aller partout et faire de toutes les nations des disciples.</p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20 bg-churchDark relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-black text-white uppercase italic mb-8">Prêt à mettre votre <span class="text-churchOrange">don</span> au service ?</h2>
            <p class="text-gray-400 italic mb-10">Inscrivez-vous dès maintenant pour passer une entrevue avec le responsable de votre département de choix.</p>
            <a href="auth.php" class="bg-white text-churchDark px-12 py-5 rounded-full font-black uppercase tracking-widest hover:bg-churchOrange hover:text-white transition-all shadow-2xl">
                S'engager maintenant
            </a>
        </div>
        <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none">
            <div class="grid grid-cols-6 h-full">
                <div class="border-r border-white"></div><div class="border-r border-white"></div><div class="border-r border-white"></div><div class="border-r border-white"></div><div class="border-r border-white"></div><div></div>
            </div>
        </div>
    </section>
 

</body>
</html>
<?php
require_once './config.php';

// Traitement de l'enregistrement local via AJAX avant l'envoi à AfriPay
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['local_save'])) {
    $stmt = $pdo->prepare("INSERT INTO donations (full_name, phone, amount, donation_type, status) VALUES (?, ?, ?, ?, 'en_attente')");
    $stmt->execute([
        $_POST['donor_name'],
        $_POST['donor_phone'],
        $_POST['amount'],
        $_POST['donation_type']
    ]);
    echo json_encode(['status' => 'success']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soutenir TIOM - Donation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' },
                    borderRadius: { '4xl': '2rem', '5xl': '3rem' }
                }
            }
        }
    </script>
    <style>
        .hero-mesh {
            background-color: #1a1a1a;
            background-image: radial-gradient(at 0% 0%, rgba(255, 140, 0, 0.15) 0px, transparent 50%), 
                              radial-gradient(at 100% 100%, rgba(255, 140, 0, 0.1) 0px, transparent 50%);
        }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#F8F9FA] font-sans text-gray-900">

    <?php include_once './assets/navbar.php'; ?>

    <section class="hero-mesh pt-32 pb-20 px-6 text-center text-white">
        <div class="max-w-4xl mx-auto">
            <span class="inline-block px-4 py-1.5 rounded-full bg-churchOrange/10 text-churchOrange text-[10px] font-black uppercase tracking-[0.3em] mb-6 border border-churchOrange/20">Générosité</span>
            <h1 class="text-5xl md:text-7xl font-black italic uppercase mb-6 tracking-tighter">
                Soutenir la <span class="text-churchOrange underline decoration-wavy underline-offset-8">Vision</span>
            </h1>
            <p class="text-gray-400 text-lg italic max-w-2xl mx-auto">
                "Donnez, et il vous sera donné : on versera dans votre sein une bonne mesure, serrée, secouée et qui déborde."
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 -mt-16 mb-24">
        <div class="grid lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white p-10 rounded-5xl shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-black uppercase italic text-churchDark mb-6 underline decoration-churchOrange">L'Impact de votre <span class="text-churchOrange">Don</span></h2>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-2xl bg-orange-50 flex items-center justify-center shrink-0"><i class="fas fa-microchip text-churchOrange text-sm"></i></div>
                            <div><h4 class="font-bold text-sm uppercase italic">Média & Digital</h4><p class="text-xs text-gray-500 mt-1">Propager l'évangile à travers le monde via nos plateformes numériques.</p></div>
                        </li>
                        <li class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center shrink-0"><i class="fas fa-users text-blue-500 text-sm"></i></div>
                            <div><h4 class="font-bold text-sm uppercase italic">Actions Sociales</h4><p class="text-xs text-gray-500 mt-1">Soutenir les familles en difficulté et les veuves de la communauté.</p></div>
                        </li>
                    </ul>
                </div>

                <div class="bg-churchDark p-10 rounded-5xl text-white relative overflow-hidden group shadow-2xl">
                    <div class="absolute -right-4 -bottom-4 text-white/5 text-8xl group-hover:rotate-12 transition-transform duration-700">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3 class="text-xl font-black uppercase italic mb-2">Faire une <span class="text-churchOrange">Promesse</span></h3>
                    <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mb-8">Si vous n'avez pas de fonds immédiats</p>
                    <a href="promesse_don.php" class="inline-flex items-center gap-3 bg-white text-churchDark px-8 py-4 rounded-2xl font-black uppercase text-[10px] tracking-widest hover:bg-churchOrange hover:text-white transition-all">
                        Je m'engage <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white p-12 rounded-5xl shadow-2xl border border-gray-100 relative">
                <div class="absolute top-8 right-10 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">Serveur Sécurisé</span>
                </div>

                <h3 class="text-2xl font-black uppercase italic text-churchDark mb-10">Détails du <span class="text-churchOrange text-outline">Paiement</span></h3>

                <form id="afripayform" name="afripayform" action="https://www.afripay.africa/checkout/index.php" method="post" class="space-y-6">
                        <input type="hidden" name="currency" value="BIF" >
                        <input type="hidden" name="comment" value="Order 122">
                        <input type="hidden" name="return_url" value="http://your-domain.site" >
                        <input type="hidden" name="app_id" value="daf418e7e44726ee2f47063da098cfc2">
                        <input type="hidden" name="app_secret" value="JDJ5JDEwJEl3SzZ4">

 
 
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 ml-2 italic">Votre Nom Complet</label>
                            <input type="text" name="client_token"  id="donor_name" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold placeholder:text-gray-300" placeholder="Ex: Jean Bosco">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 ml-2 italic">Téléphone (Lumicash)</label>
                            <input type="tel" id="donor_phone" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold placeholder:text-gray-300" placeholder="7x xx xx xx">
                        </div>
                    

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 ml-2 italic">Montant du don (BIF)</label>
                            <div class="relative">
                                <input type="number" name="amount" id="visual_amount" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-black text-2xl text-churchOrange" placeholder="5000">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 font-black text-gray-300 italic">BIF</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-gray-400 ml-2 italic">Type de Contribution</label>
                             
                            <input type="text" id="donation_type" required class="w-full p-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-churchOrange outline-none font-bold placeholder:text-gray-300" placeholder="Achat parcelle">

                        </div> 

                    <div class="pt-6">
                        <button type="button" onclick="initiatePayment()" class="w-full bg-churchDark group hover:bg-churchOrange transition-all duration-500 p-2 rounded-3xl shadow-xl shadow-gray-200">
                            <div class="flex items-center justify-center gap-4 py-4">
                                <span class="text-white font-black uppercase italic text-sm tracking-widest group-hover:scale-110 transition-transform">Valider & Payer</span>
                                <img src="https://www.afripay.africa/logos/pay_with_afripay.png" class="h-10 bg-white rounded-xl p-1.5 shadow-sm">
                            </div>
                        </button>
                    </div>

                    <p class="text-center text-[9px] text-gray-400 font-bold uppercase tracking-widest italic mt-4">
                        <i class="fas fa-shield-alt mr-1"></i> Transaction cryptée et sécurisée par AfriPay Africa
                    </p>
                </form>
            </div>
        </div>
    </section>

    <?php include_once './footer.php'; ?>

    <script>
    async function initiatePayment() {
        const name = document.getElementById('donor_name').value;
        const phone = document.getElementById('donor_phone').value;
        const amount = document.getElementById('visual_amount').value;
        const type = document.getElementById('donation_type').value;

        if(!name || !phone || !amount) {
            Swal.fire({ icon: 'error', title: 'Champs incomplets', text: 'Merci de remplir toutes vos informations.', confirmButtonColor: '#FF8C00' });
            return;
        }

        const confirm = await Swal.fire({
            title: 'Confirmation',
            text: `Voulez-vous donner ${amount} BIF pour : ${type} ? Assurez-vous d'avoir le solde sur Lumicash/EcoCash.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, Payer maintenant',
            cancelButtonText: 'Faire une promesse',
            confirmButtonColor: '#1a1a1a',
            cancelButtonColor: '#FF8C00',
            reverseButtons: true
        });

        if (confirm.isConfirmed) {
            // SAUVEGARDE LOCALE EN ATTENTE (AJAX)
            const formData = new FormData();
            formData.append('local_save', true);
            formData.append('donor_name', name);
            formData.append('donor_phone', phone);
            formData.append('amount', amount);
            formData.append('donation_type', type);

            try {
                await fetch('donation.php', { method: 'POST', body: formData });
                
                // PRÉPARATION FINALE ET ENVOI À L'API
                document.getElementById('api_amount').value = amount;
                document.getElementById('api_comment').value = `${type} de ${name}`;
                document.afripayform.submit();
            } catch (err) {
                Swal.fire('Erreur', 'Impossible de contacter le serveur.', 'error');
            }
        } else if (confirm.dismiss === Swal.DismissReason.cancel) {
            window.location.href = 'promesse_don.php';
        }
    }
    </script>
</body>
</html>
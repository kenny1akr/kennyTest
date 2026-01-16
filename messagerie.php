<?php require_once './config.php'; ?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Chat Communautaire - TIOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = { theme: { extend: { colors: { churchOrange: '#FF8C00', churchDark: '#1a1a1a' } } } }
    </script>
    <style>
        /* Masquer la barre de défilement mais garder le scroll */
        #chat-box::-webkit-scrollbar { width: 4px; }
        #chat-box::-webkit-scrollbar-thumb { background: #FF8C00; border-radius: 10px; }
        
        /* Fix pour la hauteur sur mobile (évite le bug du 100vh avec la barre URL) */
        .h-screen-fix { height: calc(100vh - 80px); }
        @media (max-width: 768px) {
            .h-screen-fix { height: calc(100vh - 70px); }
            .chat-container { border-radius: 0 !important; }
        }
    </style>
</head>
<body class="bg-gray-100 h-full overflow-hidden">

    <?php include_once './assets/navbar.php'; ?>

    <main class="w-full h-full pt-20 md:pt-24 flex flex-col items-center">
        
        <div class="chat-container w-full max-w-4xl flex-1 bg-white md:rounded-t-[3rem] shadow-2xl flex flex-col overflow-hidden border-x border-t border-gray-200">
            
            <div class="p-4 md:p-6 border-b bg-white flex items-center justify-between">
                <div class="flex items-center gap-3 md:gap-4">
                    <div class="w-10 h-10 md:w-12 md:h-12 bg-churchDark rounded-2xl flex items-center justify-center text-churchOrange shadow-inner">
                        <i class="fas fa-comments text-lg md:text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-sm md:text-lg font-black uppercase italic text-churchDark leading-none">Chat en Ensemble : Three In One Chat</h2>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            <p class="text-[9px] md:text-[10px] font-bold text-gray-400 uppercase tracking-widest">Communauté en ligne</p>
                        </div>
                    </div>
                </div>
            </div>

            <div id="chat-box" class="flex-1 overflow-y-auto p-4 md:p-8 space-y-4 bg-[#f8f9fa]">
                <div class="text-center py-10 text-gray-400 text-xs italic italic">Chargement des messages...</div>
            </div>

            <div class="p-4 md:p-6 bg-white border-t border-gray-100">
                <form id="chat-form" class="max-w-4xl mx-auto">
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-xl w-fit">
                            <i class="fas fa-user text-[10px] text-churchOrange"></i>
                            <input type="text" id="user_name" placeholder="Entrer votre Nom ici" required 
                                   class="bg-transparent border-none focus:outline-none text-[10px] font-black uppercase tracking-widest text-churchDark w-32">
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="text" id="message" autocomplete="off" placeholder="Écrire un message..." required 
                                   class="flex-1 px-5 py-3 md:py-4 bg-gray-100 rounded-2xl md:rounded-3xl focus:outline-none focus:ring-2 focus:ring-churchOrange text-sm md:text-base transition-all">
                            
                            <button type="submit" class="bg-churchDark text-white w-12 h-12 md:w-14 md:h-14 rounded-2xl shadow-lg hover:bg-churchOrange active:scale-95 transition-all flex items-center justify-center shrink-0">
                                <i class="fas fa-paper-plane text-sm md:text-base"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function loadChat() {
            $.get('chat_engine.php?action=fetch', function(data) {
                const chatBox = $('#chat-box');
                const isAtBottom = chatBox[0].scrollHeight - chatBox.scrollTop() <= chatBox.outerHeight() + 100;
                
                chatBox.html(data);
                
                // On scroll vers le bas seulement si l'utilisateur y était déjà
                if (isAtBottom) {
                    chatBox.scrollTop(chatBox[0].scrollHeight);
                }
            });
        }

        $('#chat-form').on('submit', function(e) {
            e.preventDefault();
            const messageInput = $('#message');
            const userData = {
                user_name: $('#user_name').val(),
                message: messageInput.val()
            };

            if(userData.message.trim() !== "") {
                $.post('chat_engine.php?action=send', userData, function() {
                    messageInput.val('');
                    loadChat();
                });
            }
        });

        // Actualisation intelligente
        setInterval(loadChat, 3000);
        loadChat();
    </script>
</body>
</html>
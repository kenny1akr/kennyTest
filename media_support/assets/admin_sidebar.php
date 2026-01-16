        <?php
        $menu_items = [
            ['label' => 'About', 'icon' => 'fas fa-info-circle', 'url' => 'admin_about.php'],
            ['label' => 'Annonces', 'icon' => 'fas fa-bullhorn', 'url' => 'admin_annonces.php'],
            ['label' => 'Archive', 'icon' => 'fas fa-archive', 'url' => 'admin_archive.php'],
            ['label' => 'Membres (Auth)', 'icon' => 'fas fa-user-shield', 'url' => 'admin_auth.php'],
            ['label' => 'Cellules', 'icon' => 'fas fa-home', 'url' => 'admin_cellules.php'],
            ['label' => 'Messagerie GRP', 'icon' => 'fas fa-comments', 'url' => 'admin_messagerie.php'],
            ['label' => 'Contact Page', 'icon' => 'fas fa-envelope', 'url' => 'admin_contact.php'],
            ['label' => 'Donation', 'icon' => 'fas fa-hand-holding-usd', 'url' => 'admin_donation.php'],
            ['label' => 'Events', 'icon' => 'fas fa-calendar-alt', 'url' => 'admin_events.php'],
            ['label' => 'News', 'icon' => 'fas fa-newspaper', 'url' => 'admin_news.php'],
            ['label' => 'Pastorat', 'icon' => 'fas fa-user-tie', 'url' => 'admin_pastorat.php'],
            ['label' => 'Videos', 'icon' => 'fas fa-play-circle', 'url' => 'admin_videos.php'],
        ];

        ?>
        <aside class="w-64 bg-churchDark h-screen sticky top-0 flex flex-col shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-white/5 flex items-center gap-3">
            <img src="../../../simple_church_website/logo.png" class="h-8 bg-white p-1 rounded-md">
            <span class="text-white font-black uppercase italic text-xs tracking-tighter">TIOM <span class="text-churchOrange">Admin</span></span>
        </div>

        <nav class="flex-1 overflow-y-auto no-scrollbar py-4">
            <?php foreach($menu_items as $item): ?>
            <a href="<?= $item['url'] ?>" class="sidebar-link flex items-center gap-4 px-6 py-3.5 text-gray-400 transition-all font-bold italic text-[11px] uppercase tracking-widest">
                <i class="<?= $item['icon'] ?> w-4"></i> <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="p-6 border-t border-white/5">
            <a href="logout.php" class="text-red-500 font-black uppercase italic text-[10px] tracking-widest flex items-center gap-2">
                <i class="fas fa-power-off"></i> Déconnexion
            </a>
        </div>
    </aside>
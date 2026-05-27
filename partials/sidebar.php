<aside class="dashboard-sidebar" id="dashboardSidebar">
    <div class="sidebar-header">
        <a class="brand-mark" href="#">
            <span class="brand-mark__icon"><i class="fa-solid fa-wave-square"></i></span>
            <div class="brand-mark__text">
                <strong>Admin</strong>
                <span>Dashboard</span>
            </div>
        </a>

        <button class="sidebar-close-button" id="sidebarCloseButton" type="button" aria-label="Close sidebar">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="sidebar-section">
        <p class="sidebar-section__label">Main Menu</p>
        <nav class="sidebar-navigation" aria-label="Sidebar menu">
            <?php foreach ($sidebarMenu as $menuItem): ?>
                <a class="sidebar-navigation__link<?php echo $menuItem['active'] ? ' is-active' : ''; ?>" href="#">
                    <span class="sidebar-navigation__icon">
                        <i class="fa-solid <?php echo htmlspecialchars($menuItem['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>
                    </span>
                    <span><?php echo htmlspecialchars($menuItem['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</aside>



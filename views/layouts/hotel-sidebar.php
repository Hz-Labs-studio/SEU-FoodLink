<?php
/**
 * SEU FoodLink - Hotel Dashboard Sidebar Layout
 */
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<aside class="dashboard-sidebar">
    <div class="sidebar-header">
        <a href="<?= url('hotel/dashboard.php') ?>" class="brand-logo" style="font-size: 18px;">
            <svg viewBox="0 0 48 48" fill="none" style="width: 28px; height: 28px;">
                <circle cx="24" cy="24" r="22" fill="#FFF7ED" stroke="#EA580C" stroke-width="2"/>
                <path d="M24 10C18.477 10 14 14.477 14 20C14 26.5 24 38 24 38C24 38 34 26.5 34 20C34 14.477 29.523 10 24 10Z" fill="#EA580C"/>
            </svg>
            FoodLink <span>Hotel</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <a href="<?= url('hotel/dashboard.php') ?>" class="sidebar-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="<?= url('hotel/menu.php') ?>" class="sidebar-link <?= in_array($currentPage, ['menu.php', 'add-menu.php', 'edit-menu.php']) ? 'active' : '' ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span>Menu Items</span>
        </a>

        <a href="<?= url('hotel/orders.php') ?>" class="sidebar-link <?= in_array($currentPage, ['orders.php', 'order-details.php']) ? 'active' : '' ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span>Incoming Orders</span>
        </a>

        <a href="<?= url('hotel/deliveries.php') ?>" class="sidebar-link <?= $currentPage === 'deliveries.php' ? 'active' : '' ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span>Delivery Status</span>
        </a>

        <a href="<?= url('hotel/settings.php') ?>" class="sidebar-link <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Hotel Settings</span>
        </a>

        <div style="margin: 16px 0; border-top: 1px solid var(--color-border);"></div>

        <a href="<?= url('hotel.php?id=' . $_SESSION['hotel_id']) ?>" target="_blank" class="sidebar-link">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span>View Public Menu</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= url('logout.php') ?>" class="btn btn-outline btn-sm btn-block" style="color: var(--color-danger); border-color: #FECACA;">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span>Logout</span>
        </a>
    </div>
</aside>

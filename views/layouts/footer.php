<?php
/**
 * SEU FoodLink - Public Footer Layout
 */
$cartCount = getCartItemCount();
?>
</main> <!-- End of .main-content -->

<!-- Mobile Fixed Bottom Navigation Bar (4 Items Only) -->
<nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
    <a href="<?= url('index.php') ?>" class="bottom-nav-item <?= isActivePage('index.php') ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span>Home</span>
    </a>
    <a href="<?= url('menu.php') ?>" class="bottom-nav-item <?= isActivePage('menu.php') ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <span>Explore</span>
    </a>
    <a href="<?= url('track-order.php') ?>" class="bottom-nav-item <?= isActivePage('track-order.php') ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <span>Track</span>
    </a>
    <a href="<?= url('cart.php') ?>" class="bottom-nav-item <?= isActivePage('cart.php') ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
        <span>Cart</span>
        <?php if ($cartCount > 0): ?>
            <span class="bottom-nav-badge"><?= $cartCount ?></span>
        <?php endif; ?>
    </a>
</nav>

<!-- Desktop & Tablet Site Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand-logo" style="margin-bottom: 12px;">
                    <span class="brand-mark" aria-hidden="true" style="width: 32px; height: 32px; font-size: 16px;">🍴</span>
                    <span class="brand-text-col">
                        <span class="brand-name" style="font-size: 16px;">SEU <span>FoodLink</span></span>
                        <span class="brand-sub">University Food Ordering</span>
                    </span>
                </div>
                <p class="text-muted" style="font-size: 14px; max-width: 380px; margin-bottom: 16px;">
                    Connecting South Eastern University of Sri Lanka students directly with local hotels. Order breakfast, lunch, and dinner with zero registration hassles.
                </p>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <span class="badge" style="background: #FFF7ED; color: #EA580C; border: 1px solid #FED7AA;">Cash on Delivery</span>
                    <span class="badge" style="background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">Rs. 0 Delivery Fee</span>
                    <span class="badge" style="background: #F5F5F4; color: #78716C; border: 1px solid #E7E5E4;">No Account Needed</span>
                </div>
            </div>

            <div>
                <h4 style="font-size: 16px; margin-bottom: 16px;">Quick Links</h4>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                    <li><a href="<?= url('index.php') ?>" class="text-muted">Home</a></li>
                    <li><a href="<?= url('hotels.php') ?>" class="text-muted">Explore Hotels</a></li>
                    <li><a href="<?= url('menu.php') ?>" class="text-muted">Food Menus</a></li>
                    <li><a href="<?= url('track-order.php') ?>" class="text-muted">Track My Order</a></li>
                    <li><a href="<?= url('cart.php') ?>" class="text-muted">Shopping Cart</a></li>
                </ul>
            </div>

            <div>
                <h4 style="font-size: 16px; margin-bottom: 16px;">Hotel Management</h4>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; font-size: 14px;">
                    <?php if (isset($_SESSION['hotel_id'])): ?>
                        <li><a href="<?= url('hotel/dashboard.php') ?>" class="text-muted">Hotel Dashboard</a></li>
                        <li><a href="<?= url('hotel/menu.php') ?>" class="text-muted">Manage Menu</a></li>
                        <li><a href="<?= url('hotel/orders.php') ?>" class="text-muted">Manage Orders</a></li>
                        <li><a href="<?= url('logout.php') ?>" class="text-muted">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?= url('login.php') ?>" class="text-muted">Hotel Staff Login</a></li>
                        <li><a href="<?= url('register-hotel.php') ?>" class="text-muted">Register Restaurant</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> SEU FoodLink. South Eastern University of Sri Lanka.</p>
        </div>
    </div>
</footer>

<!-- Reusable JavaScript Files -->
<script src="<?= url('assets/js/main.js') ?>"></script>
<script src="<?= url('assets/js/cart.js') ?>"></script>
<script src="<?= url('assets/js/search.js') ?>"></script>
<script src="<?= url('assets/js/validation.js') ?>"></script>
</body>
</html>

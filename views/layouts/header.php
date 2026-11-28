<?php
/**
 * SEU FoodLink - Public Header Layout
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../includes/functions.php';
$cartCount = getCartItemCount();
$pageTitle = isset($pageTitle) ? $pageTitle . " - SEU FoodLink" : "SEU FoodLink - Campus Food Ordering";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="Centralized food ordering platform for South Eastern University of Sri Lanka students and surrounding restaurants.">
    <link rel="icon" type="image/svg+xml" href="<?= url('assets/images/logo.svg') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/student.css') ?>">
    <script>
        window.SEU_BASE_URL = "<?= url('') ?>";
        window.SEU_CART_URL = "<?= url('cart-action.php') ?>";
    </script>
</head>
<body>

<!-- Desktop & Tablet Header -->
<header class="site-header">
    <div class="container header-container">
        <!-- Logo with Design System Brand Mark -->
        <a href="<?= url('index.php') ?>" class="brand-logo" aria-label="SEU FoodLink Home">
            <span class="brand-mark" aria-hidden="true">🍴</span>
            <span class="brand-text-col">
                <span class="brand-name">SEU <span>FoodLink</span></span>
                <span class="brand-sub">University Food Ordering</span>
            </span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="main-nav" aria-label="Main Navigation">
            <a href="<?= url('index.php') ?>" class="nav-link <?= isActivePage('index.php') ?>">Home</a>
            <a href="<?= url('hotels.php') ?>" class="nav-link <?= isActivePage('hotels.php') ?>">Hotels</a>
            <a href="<?= url('menu.php') ?>" class="nav-link <?= isActivePage('menu.php') ?>">Explore Food</a>
            <a href="<?= url('track-order.php') ?>" class="nav-link <?= isActivePage('track-order.php') ?>">Track Order</a>
        </nav>

        <!-- Right Header Actions -->
        <div class="header-actions">
            <!-- Cart Pill -->
            <a href="<?= url('cart.php') ?>" class="cart-pill" aria-label="View Cart">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Cart</span>
                <span class="cart-pill-count" style="<?= $cartCount > 0 ? '' : 'display:none;' ?>"><?= $cartCount ?></span>
            </a>

            <!-- Hotel Portal Link -->
            <?php if (isset($_SESSION['hotel_id'])): ?>
                <a href="<?= url('hotel/dashboard.php') ?>" class="btn btn-outline btn-sm">
                    Dashboard
                </a>
            <?php else: ?>
                <a href="<?= url('login.php') ?>" class="btn btn-outline btn-sm">
                    Hotel Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Main Page Content Starts -->
<main class="main-content">
    <div class="container" style="margin-top: 16px;">
        <?php displayFlashMessage(); ?>
    </div>

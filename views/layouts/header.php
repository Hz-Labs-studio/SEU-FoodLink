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
        <!-- Logo -->
        <a href="<?= url('index.php') ?>" class="brand-logo" aria-label="SEU FoodLink Home">
            <svg viewBox="0 0 48 48" fill="none">
                <circle cx="24" cy="24" r="22" fill="#FFF7ED" stroke="#EA580C" stroke-width="2"/>
                <path d="M24 10C18.477 10 14 14.477 14 20C14 26.5 24 38 24 38C24 38 34 26.5 34 20C34 14.477 29.523 10 24 10Z" fill="#EA580C"/>
                <path d="M21 16V22M23 16V22M21 19H23" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M26.5 16C25.67 16 25 16.67 25 17.5V20.5C25 21.33 25.67 22 26.5 22V25" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            SEU <span>FoodLink</span>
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

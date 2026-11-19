<?php
/**
 * SEU FoodLink - Hotel Dashboard Header Layout
 */
require_once __DIR__ . '/../../includes/auth-check.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Hotel.php';
require_once __DIR__ . '/../../includes/functions.php';

$hotelModel = new Hotel($pdo);
$currentHotel = $hotelModel->findById($currentHotelId);
$pageTitle = isset($pageTitle) ? $pageTitle . " - Hotel Management" : "Hotel Dashboard - SEU FoodLink";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= h($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= url('assets/images/logo.svg') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= url('assets/css/dashboard.css') ?>">
    <script>
        window.SEU_BASE_URL = "<?= url('') ?>";
    </script>
</head>
<body>

<div class="dashboard-layout">
    <!-- Desktop Sidebar -->
    <?php include __DIR__ . '/hotel-sidebar.php'; ?>

    <!-- Main Content Area -->
    <div class="dashboard-main">
        <!-- Topbar -->
        <header class="dashboard-topbar">
            <div class="dashboard-topbar-left">
                <a href="<?= url('hotel/dashboard.php') ?>" class="brand-logo" style="display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px; font-weight: 700; color: var(--color-text);">
                        <?= h($currentHotel['hotel_name'] ?? 'Hotel') ?>
                    </span>
                </a>
                
                <?php if ($currentHotel && $currentHotel['is_accepting_orders']): ?>
                    <span class="badge badge-open">
                        <span class="badge-dot"></span> Accepting Orders
                    </span>
                <?php else: ?>
                    <span class="badge badge-closed">
                        <span class="badge-dot"></span> Orders Closed
                    </span>
                <?php endif; ?>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <!-- Quick Order Toggle Form -->
                <form action="<?= url('controllers/HotelController.php') ?>" method="POST" style="display: inline-flex; align-items: center;">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="toggle-orders">
                    <input type="hidden" name="is_accepting_orders" value="<?= $currentHotel['is_accepting_orders'] ? '0' : '1' ?>">
                    <button type="submit" class="btn btn-sm <?= $currentHotel['is_accepting_orders'] ? 'btn-outline' : 'btn-success' ?>" title="Click to change order-taking status">
                        <?= $currentHotel['is_accepting_orders'] ? 'Pause Orders' : 'Open Orders' ?>
                    </button>
                </form>

                <a href="<?= url('logout.php') ?>" class="btn btn-outline btn-sm" style="color: var(--color-danger); border-color: #FECACA;">
                    Logout
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-content">
            <?php displayFlashMessage(); ?>

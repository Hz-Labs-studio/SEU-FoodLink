<?php
/**
 * SEU FoodLink - Hotel Login Page
 */
$pageTitle = "Hotel Portal Login";
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in as hotel, redirect to dashboard
if (isset($_SESSION['hotel_id'])) {
    redirect('hotel/dashboard.php');
}

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 32px; max-width: 480px;">
    <div class="card" style="padding: 32px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-flex; margin-bottom: 8px;">
                <svg viewBox="0 0 48 48" fill="none" style="width: 40px; height: 40px;">
                    <circle cx="24" cy="24" r="22" fill="#FFF7ED" stroke="#EA580C" stroke-width="2"/>
                    <path d="M24 10C18.477 10 14 14.477 14 20C14 26.5 24 38 24 38C24 38 34 26.5 34 20C34 14.477 29.523 10 24 10Z" fill="#EA580C"/>
                </svg>
            </div>
            <h1 style="font-size: 22px;">Hotel Partner Login</h1>
            <p class="text-muted" style="font-size: 13px;">Manage your daily food menus, orders, and deliveries</p>
        </div>

        <form action="<?= url('controllers/AuthController.php') ?>" method="POST" data-validate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="login">

            <div class="form-group">
                <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="e.g. abc@restaurant.com" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Log In to Dashboard &rarr;
                </button>
            </div>
        </form>

        <!-- Demo Credentials Helper -->
        <div style="margin-top: 24px; padding: 14px; background-color: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px dashed var(--color-border); font-size: 12px;">
            <strong style="color: var(--color-primary);">Demo Hotel Accounts:</strong>
            <ul style="margin: 6px 0 0 16px; color: var(--color-text-secondary);">
                <li><code>abc@restaurant.com</code> / <code>Test@1234</code> (ABC Restaurant)</li>
                <li><code>cityfood@gmail.com</code> / <code>Test@1234</code> (City Food Corner)</li>
            </ul>
        </div>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            <span class="text-muted">New hotel near SEUSL?</span>
            <a href="<?= url('register-hotel.php') ?>" class="text-primary" style="font-weight: 600;">Register Restaurant</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

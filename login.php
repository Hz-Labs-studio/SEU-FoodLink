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
                <span class="brand-mark" aria-hidden="true" style="width: 44px; height: 44px; font-size: 22px;">🍴</span>
            </div>
            <h1 style="font-size: 22px;">Hotel Partner Login</h1>
            <p class="text-muted" style="font-size: 13px;">Manage your daily food menus, orders, and deliveries</p>
        </div>

        <form action="<?= url('controllers/AuthController.php') ?>" method="POST" data-validate id="login-form">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="login">

            <div class="form-group">
                <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                <input type="email" id="email" name="email" class="form-control" placeholder="e.g. abc@restaurant.com" autocomplete="username" required autofocus>
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label class="form-label" for="password" style="margin-bottom: 0;">Password <span class="required">*</span></label>
                    <button type="button" onclick="togglePassVisibility()" style="background: none; border: none; font-size: 12px; color: var(--color-primary); cursor: pointer; padding: 0;">Show Password</button>
                </div>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-login-submit">
                    Log In to Dashboard &rarr;
                </button>
            </div>
        </form>

        <!-- Demo Credentials Helper with 1-Click Auto Fill -->
        <div style="margin-top: 24px; padding: 14px; background-color: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px dashed var(--color-border); font-size: 13px;">
            <div style="font-weight: 600; color: var(--color-primary-dark); margin-bottom: 8px;">
                🔑 Quick Demo Hotel Accounts (Click to Fill):
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline" style="text-align: left; justify-content: space-between; display: flex; width: 100%; padding: 8px 12px; font-size: 12px; background: white;" onclick="fillDemo('abc@restaurant.com', 'Test@1234')">
                    <span><strong>ABC Restaurant</strong> (<code>abc@restaurant.com</code>)</span>
                    <span style="color: var(--color-primary); font-weight: 600;">Fill &rarr;</span>
                </button>
                <button type="button" class="btn btn-sm btn-outline" style="text-align: left; justify-content: space-between; display: flex; width: 100%; padding: 8px 12px; font-size: 12px; background: white;" onclick="fillDemo('cityfood@gmail.com', 'Test@1234')">
                    <span><strong>City Food Corner</strong> (<code>cityfood@gmail.com</code>)</span>
                    <span style="color: var(--color-primary); font-weight: 600;">Fill &rarr;</span>
                </button>
            </div>
        </div>

        <script>
        function fillDemo(email, pass) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            emailInput.value = email;
            passInput.value = pass;
            passInput.type = 'text'; // Show password so user can verify it
            const toggleBtn = document.querySelector('button[onclick="togglePassVisibility()"]');
            if (toggleBtn) toggleBtn.textContent = 'Hide Password';
        }
        function togglePassVisibility() {
            const passInput = document.getElementById('password');
            const toggleBtn = document.querySelector('button[onclick="togglePassVisibility()"]');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                if (toggleBtn) toggleBtn.textContent = 'Hide Password';
            } else {
                passInput.type = 'password';
                if (toggleBtn) toggleBtn.textContent = 'Show Password';
            }
        }
        </script>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            <span class="text-muted">New hotel near SEUSL?</span>
            <a href="<?= url('register-hotel.php') ?>" class="text-primary" style="font-weight: 600;">Register Restaurant</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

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

<style>
@keyframes cardPop {
    0% { opacity: 0; transform: translateY(16px) scale(0.98); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}
.login-animated-card {
    animation: cardPop 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
.demo-fill-card-btn {
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
}
.demo-fill-card-btn:hover {
    transform: translateY(-2px);
    border-color: var(--color-primary) !important;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.15);
}
.demo-fill-card-btn:active {
    transform: scale(0.98);
}
.demo-fill-card-btn.active-fill {
    border-color: var(--color-success) !important;
    background-color: #F0FDF4 !important;
}
#btn-login-submit .arrow-icon {
    display: inline-block;
    transition: transform 0.2s ease;
}
#btn-login-submit:hover .arrow-icon {
    transform: translateX(5px);
}
.form-control:focus {
    transform: translateY(-1px);
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.18);
    transition: all 0.2s ease;
}
</style>

<div class="container" style="padding-top: 32px; max-width: 480px;">
    <div class="card login-animated-card" style="padding: 32px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-flex; margin-bottom: 8px;">
                <span class="brand-mark" aria-hidden="true" style="width: 44px; height: 44px; font-size: 22px; transition: transform 0.3s ease;">🍴</span>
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
                    <button type="button" onclick="togglePassVisibility()" style="background: none; border: none; font-size: 12px; color: var(--color-primary); cursor: pointer; padding: 0; font-weight: 600;">Show Password</button>
                </div>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-login-submit">
                    <span>Log In to Dashboard</span>
                    <span class="arrow-icon">&rarr;</span>
                </button>
            </div>
        </form>

        <!-- Demo Credentials Helper with 1-Click Auto Fill -->
        <div style="margin-top: 24px; padding: 14px; background-color: var(--color-surface-muted); border-radius: var(--radius-md); border: 1px dashed var(--color-border); font-size: 13px;">
            <div style="font-weight: 600; color: var(--color-primary-dark); margin-bottom: 8px; display: flex; align-items: center; gap: 6px;">
                <span>🔑</span> Quick Demo Accounts (Click to Auto-Fill):
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <button type="button" class="btn btn-sm btn-outline demo-fill-card-btn" id="demo-btn-abc" style="text-align: left; justify-content: space-between; display: flex; width: 100%; padding: 10px 14px; font-size: 12px; background: white;" onclick="fillDemo('abc@restaurant.com', 'Test@1234', this)">
                    <span><strong>ABC Restaurant</strong> (<code>abc@restaurant.com</code>)</span>
                    <span style="color: var(--color-primary); font-weight: 700;">Fill &rarr;</span>
                </button>
                <button type="button" class="btn btn-sm btn-outline demo-fill-card-btn" id="demo-btn-city" style="text-align: left; justify-content: space-between; display: flex; width: 100%; padding: 10px 14px; font-size: 12px; background: white;" onclick="fillDemo('cityfood@gmail.com', 'Test@1234', this)">
                    <span><strong>City Food Corner</strong> (<code>cityfood@gmail.com</code>)</span>
                    <span style="color: var(--color-primary); font-weight: 700;">Fill &rarr;</span>
                </button>
            </div>
        </div>

        <script>
        function fillDemo(email, pass, btn) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            emailInput.value = email;
            passInput.value = pass;
            passInput.type = 'text'; // Show password so user can verify it
            const toggleBtn = document.querySelector('button[onclick="togglePassVisibility()"]');
            if (toggleBtn) toggleBtn.textContent = 'Hide Password';

            // Visual feedback
            document.querySelectorAll('.demo-fill-card-btn').forEach(b => b.classList.remove('active-fill'));
            if (btn) btn.classList.add('active-fill');
            
            // Brief highlight on submit button
            const submitBtn = document.getElementById('btn-login-submit');
            submitBtn.style.transform = 'scale(1.02)';
            setTimeout(() => { submitBtn.style.transform = ''; }, 200);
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

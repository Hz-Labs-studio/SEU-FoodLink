<?php
/**
 * SEU FoodLink - Hotel Registration Page
 */
$pageTitle = "Register Your Restaurant";
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['hotel_id'])) {
    redirect('hotel/dashboard.php');
}

$regErrors = $_SESSION['reg_errors'] ?? [];
$regData   = $_SESSION['reg_data'] ?? [];
unset($_SESSION['reg_errors'], $_SESSION['reg_data']);

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 32px; max-width: 580px;">
    <div class="card" style="padding: 32px;">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="display: inline-flex; margin-bottom: 8px;">
                <span class="brand-mark" aria-hidden="true" style="width: 44px; height: 44px; font-size: 22px;">🍴</span>
            </div>
            <h1 style="font-size: 24px;">Register Your Hotel / Restaurant</h1>
            <p class="text-muted" style="font-size: 13px;">Join SEU FoodLink to receive and manage campus student food orders</p>
        </div>

        <?php if (!empty($regErrors)): ?>
            <div class="alert alert-error" style="margin-bottom: 20px;">
                <span class="alert-icon">⚠️</span>
                <div class="alert-text">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($regErrors as $err): ?>
                            <li><?= h($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= url('controllers/AuthController.php') ?>" method="POST" data-validate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <label class="form-label" for="hotel_name">Hotel / Restaurant Name <span class="required">*</span></label>
                <input type="text" id="hotel_name" name="hotel_name" class="form-control" placeholder="e.g. ABC Restaurant" value="<?= h($regData['hotel_name'] ?? '') ?>" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="owner_name">Owner / Contact Person Name <span class="required">*</span></label>
                <input type="text" id="owner_name" name="owner_name" class="form-control" placeholder="e.g. Mohamed Rizwan" value="<?= h($regData['owner_name'] ?? '') ?>" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="email">Login Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="e.g. contact@restaurant.com" value="<?= h($regData['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Hotel Telephone / Mobile Number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="07XXXXXXXX (10 digits)" value="<?= h($regData['phone'] ?? '') ?>" required pattern="0[0-9]{9}">
                    <span class="form-hint">Displayed to students for order inquiries</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Restaurant Address / Location <span class="required">*</span></label>
                <input type="text" id="address" name="address" class="form-control" placeholder="e.g. Main Gate, South Eastern University Road" value="<?= h($regData['address'] ?? '') ?>" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required minlength="6">
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password <span class="required">*</span></label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Create Hotel Account &rarr;
                </button>
            </div>
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            <span class="text-muted">Already registered?</span>
            <a href="<?= url('login.php') ?>" class="text-primary" style="font-weight: 600;">Log In</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

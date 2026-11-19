<?php
/**
 * SEU FoodLink - Hotel Settings & Profile Page
 */
$pageTitle = "Hotel Settings";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../includes/functions.php';

$hotelModel = new Hotel($pdo);
$hotel      = $hotelModel->findById($currentHotelId);

$profileErrors = $_SESSION['profile_errors'] ?? [];
unset($_SESSION['profile_errors']);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 24px;">Hotel Settings & Profile</h1>
        <p class="text-muted" style="font-size: 14px;">Manage your restaurant contact details and order acceptance status</p>
    </div>

    <!-- Order Taking Control Box -->
    <div class="card" style="padding: 24px; margin-bottom: 24px; border-left: 4px solid var(--color-primary);">
        <h2 style="font-size: 18px; margin-bottom: 8px;">Order Taking Status</h2>
        <p class="text-muted" style="font-size: 13px; margin-bottom: 16px;">
            Control whether students can place new orders from your restaurant right now.
        </p>

        <form action="<?= url('controllers/HotelController.php') ?>" method="POST" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="toggle-orders">
            
            <div style="display: flex; align-items: center; gap: 12px;">
                <?php if ($hotel['is_accepting_orders']): ?>
                    <span class="badge badge-open" style="font-size: 14px; padding: 6px 14px;">
                        <span class="badge-dot"></span> OPEN - Currently Accepting Orders
                    </span>
                    <input type="hidden" name="is_accepting_orders" value="0">
                <?php else: ?>
                    <span class="badge badge-closed" style="font-size: 14px; padding: 6px 14px;">
                        <span class="badge-dot"></span> CLOSED - Not Taking Orders
                    </span>
                    <input type="hidden" name="is_accepting_orders" value="1">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-sm <?= $hotel['is_accepting_orders'] ? 'btn-danger' : 'btn-success' ?>">
                <?= $hotel['is_accepting_orders'] ? 'Close Order Taking' : 'Open Order Taking' ?>
            </button>
        </form>
    </div>

    <!-- Hotel Profile Details Form -->
    <div class="card" style="padding: 28px;">
        <h2 style="font-size: 18px; margin-bottom: 16px; border-bottom: 1px solid var(--color-border); padding-bottom: 8px;">
            Business Profile Details
        </h2>

        <?php if (!empty($profileErrors)): ?>
            <div class="alert alert-error" style="margin-bottom: 20px;">
                <span class="alert-icon">⚠️</span>
                <div class="alert-text">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($profileErrors as $err): ?>
                            <li><?= h($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= url('controllers/HotelController.php') ?>" method="POST" data-validate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="update-profile">

            <div class="form-group">
                <label class="form-label" for="hotel_name">Restaurant / Hotel Name <span class="required">*</span></label>
                <input type="text" id="hotel_name" name="hotel_name" class="form-control" value="<?= h($hotel['hotel_name']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="owner_name">Owner / Manager Name <span class="required">*</span></label>
                <input type="text" id="owner_name" name="owner_name" class="form-control" value="<?= h($hotel['owner_name']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone / Mobile Number <span class="required">*</span></label>
                <input type="tel" id="phone" name="phone" class="form-control" value="<?= h($hotel['phone']) ?>" required pattern="0[0-9]{9}">
                <span class="form-hint">Displayed to students so they can call you regarding their meal or delivery</span>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Address / Location Near Campus <span class="required">*</span></label>
                <input type="text" id="address" name="address" class="form-control" value="<?= h($hotel['address']) ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Registered Email</label>
                <input type="text" class="form-control" value="<?= h($hotel['email']) ?>" disabled style="background-color: var(--color-surface-muted);">
                <span class="form-hint">Used for logging in to your dashboard</span>
            </div>

            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

<?php
/**
 * SEU FoodLink - Order Success Confirmation Page
 */
$pageTitle = "Order Placed Successfully!";
require_once __DIR__ . '/includes/functions.php';

$lastOrder = $_SESSION['last_order'] ?? null;

if (!$lastOrder) {
    redirect('index.php');
}

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px;">
    <div class="receipt-card">
        <div class="receipt-icon">✓</div>
        
        <h1 style="font-size: 26px; margin-bottom: 8px;">Order Placed Successfully!</h1>
        <p class="text-muted" style="font-size: 15px; margin-bottom: 24px;">
            The hotel has received your order and will begin preparing it shortly.
        </p>

        <!-- Order Number Box -->
        <div class="order-number-display">
            <span style="font-size: 12px; font-weight: 700; color: var(--color-primary-dark); text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 4px;">
                YOUR ORDER NUMBER
            </span>
            <div class="order-number-value" id="order-num-text">
                <?= h($lastOrder['order_number']) ?>
            </div>
            <div style="margin-top: 10px;">
                <button type="button" class="btn btn-sm btn-outline" data-copy="<?= h($lastOrder['order_number']) ?>">
                    📋 Copy Order Number
                </button>
            </div>
        </div>

        <!-- Order Key Details -->
        <div class="card" style="padding: 20px; text-align: left; margin-bottom: 24px; background-color: var(--color-surface-muted);">
            <div class="summary-row">
                <span class="text-muted">Customer Name:</span>
                <strong><?= h($lastOrder['customer_name'] ?? '') ?></strong>
            </div>
            <?php if (!empty($lastOrder['customer_phone'])): ?>
            <div class="summary-row">
                <span class="text-muted">Contact Mobile:</span>
                <strong><?= h($lastOrder['customer_phone']) ?></strong>
            </div>
            <?php endif; ?>
            <?php if (!empty($lastOrder['delivery_location'])): ?>
            <div class="summary-row">
                <span class="text-muted">Delivery Location:</span>
                <strong><?= h($lastOrder['delivery_location']) ?></strong>
            </div>
            <?php endif; ?>
            <div class="summary-row">
                <span class="text-muted">Restaurant / Hotel:</span>
                <strong><?= h($lastOrder['hotel_name'] ?? '') ?></strong>
            </div>
            <div class="summary-row">
                <span class="text-muted">Total Payable:</span>
                <strong style="color: var(--color-primary); font-size: 16px;"><?= formatPrice($lastOrder['total_amount'] ?? 0) ?></strong>
            </div>
            <div class="summary-row">
                <span class="text-muted">Payment Method:</span>
                <span class="badge" style="background: #FFF7ED; color: #EA580C;">Cash on Delivery</span>
            </div>
            <div class="summary-row">
                <span class="text-muted">Delivery Charge:</span>
                <span class="free-tag">Rs. 0.00</span>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="<?= url('track-order.php?order_number=' . urlencode((string)($lastOrder['order_number'] ?? '')) . '&customer_phone=' . urlencode((string)($lastOrder['customer_phone'] ?? ''))) ?>" class="btn btn-primary btn-lg">
                Track My Order Status &rarr;
            </a>
            <a href="<?= url('index.php') ?>" class="btn btn-outline">
                Return to Homepage
            </a>
        </div>

        <p class="text-muted" style="font-size: 13px; margin-top: 24px;">
            💡 <strong>Tip:</strong> Keep this order number and your phone number to check your preparation and delivery progress anytime!
        </p>
    </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

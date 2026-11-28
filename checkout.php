<?php
/**
 * SEU FoodLink - Checkout Page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "Checkout - Finalize Your Order";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/includes/functions.php';

$menuModel  = new MenuItem($pdo);
$hotelModel = new Hotel($pdo);

$cart = $_SESSION['cart'] ?? [];
$cartHotelId = $_SESSION['cart_hotel_id'] ?? null;

if (empty($cart) || !$cartHotelId) {
    setFlashMessage('error', 'Your cart is empty. Please add items before checking out.');
    redirect('menu.php');
}

$cartHotel = $hotelModel->findById($cartHotelId);
if (!$cartHotel || !$cartHotel['is_accepting_orders']) {
    setFlashMessage('error', 'This hotel is not currently accepting orders. Please choose another hotel.');
    redirect('cart.php');
}

$items = [];
$totalAmount = 0;

foreach ($cart as $itemId => $qty) {
    $item = $menuModel->findById($itemId);
    if ($item) {
        $lineTotal = $item['price'] * $qty;
        $totalAmount += $lineTotal;
        $items[] = [
            'item_id'   => $item['item_id'],
            'item_name' => $item['item_name'],
            'price'     => $item['price'],
            'quantity'  => $qty,
            'subtotal'  => $lineTotal,
        ];
    }
}

$checkoutErrors = $_SESSION['checkout_errors'] ?? [];
unset($_SESSION['checkout_errors']);

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px; max-width: 1040px;">
    <!-- Page Header -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 26px;">Complete Your Order</h1>
        <p class="text-muted" style="font-size: 14px;">Cash on Delivery &middot; Rs. 0.00 Delivery Fee &middot; No Account Required</p>
    </div>

    <?php if (!empty($checkoutErrors)): ?>
        <div class="alert alert-error" style="margin-bottom: 24px;">
            <span class="alert-icon">⚠️</span>
            <div class="alert-text">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($checkoutErrors as $err): ?>
                        <li><?= h($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <div class="checkout-grid">
        <!-- Left: Customer Details Form -->
        <div class="card" style="padding: 28px;">
            <h2 style="font-size: 18px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
                <span>👤</span> Student / Customer Information
            </h2>

            <form action="<?= url('controllers/OrderController.php') ?>" method="POST" data-validate id="checkout-form">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="place">

                <!-- Customer Name -->
                <div class="form-group">
                    <label class="form-label" for="customer_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="e.g. Mohamed Rizwan" required autofocus>
                    <span class="form-hint">So hotel staff know who to deliver to</span>
                </div>

                <!-- Mobile Number -->
                <div class="form-group">
                    <label class="form-label" for="customer_phone">Mobile Number <span class="required">*</span></label>
                    <input type="tel" id="customer_phone" name="customer_phone" class="form-control" placeholder="07XXXXXXXX (10 digits)" required pattern="0[0-9]{9}">
                    <span class="form-hint">Hotel will contact you upon delivery arrival</span>
                </div>

                <!-- Delivery Location -->
                <div class="form-group">
                    <label class="form-label" for="delivery_location">Delivery Location on Campus <span class="required">*</span></label>
                    <input type="text" id="delivery_location" name="delivery_location" class="form-control" placeholder="e.g. Hostel Block B Room 104, or Faculty of Technology" required>
                    <span class="form-hint">Be specific to avoid delivery delays</span>
                </div>

                <!-- Payment Method Notice -->
                <div style="background-color: var(--color-surface-muted); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 16px; margin: 20px 0;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                        <span style="font-size: 20px;">💵</span>
                        <strong style="font-size: 15px;">Payment Method: Cash on Delivery</strong>
                    </div>
                    <p class="text-muted" style="font-size: 13px; margin: 0;">
                        Pay the exact amount directly in cash to the hotel delivery person when you receive your food.
                    </p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-confirm-order">
                    Confirm & Place Order &rarr;
                </button>
            </form>
        </div>

        <!-- Right: Order Summary Breakdown -->
        <div>
            <div class="order-summary-box">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <h3 style="font-size: 18px;">Order Details</h3>
                    <span class="badge" style="background: #FFF7ED; color: #EA580C;"><?= count($items) ?> items</span>
                </div>

                <div style="font-size: 14px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--color-border);">
                    <span class="text-muted">Restaurant:</span>
                    <strong style="color: var(--color-text); display: block; font-size: 15px; margin-top: 2px;">
                        <?= h($cartHotel['hotel_name']) ?>
                    </strong>
                    <span class="text-muted" style="font-size: 12px;">📞 <?= h($cartHotel['phone']) ?></span>
                </div>

                <!-- Items list -->
                <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px; max-height: 220px; overflow-y: auto;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <div>
                                <span><?= h($item['item_name']) ?></span>
                                <span class="text-muted" style="font-size: 12px;"> &times; <?= $item['quantity'] ?></span>
                            </div>
                            <span style="font-weight: 600;"><?= formatPrice($item['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Totals -->
                <div class="summary-row" style="border-top: 1px solid var(--color-border); padding-top: 12px;">
                    <span class="text-muted">Food Subtotal</span>
                    <strong><?= formatPrice($totalAmount) ?></strong>
                </div>

                <div class="summary-row">
                    <span class="text-muted">Delivery Charge</span>
                    <span class="free-tag">Rs. 0.00</span>
                </div>

                <div class="summary-row total-row">
                    <span>Total Payable</span>
                    <span><?= formatPrice($totalAmount) ?></span>
                </div>
            </div>

            <div style="margin-top: 16px; text-align: center;">
                <a href="<?= url('cart.php') ?>" class="text-muted" style="font-size: 13px;">
                    &larr; Return to Cart to modify quantities
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('checkout-form').addEventListener('submit', function() {
    const btn = document.getElementById('btn-confirm-order');
    btn.disabled = true;
    btn.innerHTML = 'Placing your order...';
});
</script>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

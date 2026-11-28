<?php
/**
 * SEU FoodLink - Shopping Cart Page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "Your Shopping Cart";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/includes/functions.php';

$menuModel  = new MenuItem($pdo);
$hotelModel = new Hotel($pdo);

$cart = $_SESSION['cart'] ?? [];
$cartHotelId = $_SESSION['cart_hotel_id'] ?? null;
$cartHotel   = $cartHotelId ? $hotelModel->findById($cartHotelId) : null;

$items    = [];
$subtotal = 0;

foreach ($cart as $itemId => $qty) {
    $item = $menuModel->findById($itemId);
    if ($item) {
        $lineTotal = $item['price'] * $qty;
        $subtotal += $lineTotal;
        $items[] = [
            'item_id'      => $item['item_id'],
            'item_name'    => $item['item_name'],
            'price'        => $item['price'],
            'quantity'     => $qty,
            'subtotal'     => $lineTotal,
            'image_path'   => $item['image_path'],
            'is_available' => $item['is_available'],
        ];
    }
}

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px; max-width: 960px;">
    <!-- Page Title -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 26px;">Your Shopping Cart</h1>
        <p class="text-muted" style="font-size: 14px;">Review your items before proceeding to checkout</p>
    </div>

    <?php if (empty($items)): ?>
        <!-- Empty Cart State -->
        <div class="card" style="padding: 60px 24px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 16px;">🛒</div>
            <h2 style="font-size: 20px; margin-bottom: 8px;">Your cart is currently empty</h2>
            <p class="text-muted" style="font-size: 14px; max-width: 400px; margin: 0 auto 24px;">
                You haven't added any food items yet. Explore delicious breakfasts, lunches, and dinners from hotels near SEUSL.
            </p>
            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                <a href="<?= url('menu.php') ?>" class="btn btn-primary">Explore Food Menu</a>
                <a href="<?= url('hotels.php') ?>" class="btn btn-outline">Browse Hotels</a>
            </div>
        </div>
    <?php else: ?>
        <!-- Hotel Reminder Banner -->
        <?php if ($cartHotel): ?>
            <div class="cart-hotel-warning">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 24px;">🏪</span>
                    <div>
                        <strong style="color: var(--color-primary-dark); font-size: 15px;">Ordering from: <?= h($cartHotel['hotel_name']) ?></strong>
                        <p class="text-muted" style="font-size: 12px;"><?= h($cartHotel['address']) ?></p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="<?= url('hotel.php?id=' . $cartHotel['hotel_id']) ?>" class="btn btn-outline btn-sm">
                        + Add More Items
                    </a>
                    <form action="<?= url('cart-action.php') ?>" method="POST" onsubmit="return confirm('Clear all items from your cart?');">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-sm btn-outline" style="color: var(--color-danger); border-color: #FECACA;">
                            Clear Cart
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Cart Items Table / List -->
        <div class="card cart-table-wrapper" style="margin-bottom: 24px;">
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Unit Price</th>
                            <th style="text-align: center;">Quantity</th>
                            <th style="text-align: right;">Subtotal</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?= getFoodImage($item['image_path']) ?>" alt="<?= h($item['item_name']) ?>" style="width: 52px; height: 52px; border-radius: var(--radius-sm); object-fit: cover;">
                                        <div>
                                            <strong style="font-size: 15px;"><?= h($item['item_name']) ?></strong>
                                            <?php if (!$item['is_available']): ?>
                                                <div style="margin-top: 2px;">
                                                    <span class="badge badge-sold-out" style="padding: 2px 6px; font-size: 10px;">Sold Out</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= formatPrice($item['price']) ?></td>
                                <td style="text-align: center;">
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn btn-qty-adj" data-item-id="<?= $item['item_id'] ?>" data-delta="-1">&minus;</button>
                                        <input type="hidden" id="qty-<?= $item['item_id'] ?>" value="<?= $item['quantity'] ?>">
                                        <span class="qty-val"><?= $item['quantity'] ?></span>
                                        <button type="button" class="qty-btn btn-qty-adj" data-item-id="<?= $item['item_id'] ?>" data-delta="1">&plus;</button>
                                    </div>
                                </td>
                                <td style="text-align: right; font-weight: 700;">
                                    <?= formatPrice($item['subtotal']) ?>
                                </td>
                                <td style="text-align: center;">
                                    <form action="<?= url('cart-action.php') ?>" method="POST" onsubmit="return confirm('Remove this item?');" style="display: inline;">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline" style="color: var(--color-danger); padding: 4px 10px;" title="Remove item">
                                            &times;
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Price Summary & Checkout Action -->
        <div class="order-summary-box" style="margin-left: auto; max-width: 440px;">
            <h3 style="font-size: 18px; margin-bottom: 16px;">Order Summary</h3>
            
            <div class="summary-row">
                <span class="text-muted">Food Subtotal</span>
                <strong><?= formatPrice($subtotal) ?></strong>
            </div>

            <div class="summary-row">
                <span class="text-muted">Delivery Charge</span>
                <span class="free-tag">Rs. 0.00 (FREE)</span>
            </div>

            <div class="summary-row">
                <span class="text-muted">Payment Method</span>
                <span class="badge" style="background: #FFF7ED; color: #EA580C;">Cash on Delivery</span>
            </div>

            <div class="summary-row total-row">
                <span>Total Amount</span>
                <span><?= formatPrice($subtotal) ?></span>
            </div>

            <div style="margin-top: 20px;">
                <a href="<?= url('checkout.php') ?>" class="btn btn-primary btn-block btn-lg">
                    Proceed to Checkout &rarr;
                </a>
            </div>

            <p class="text-muted" style="font-size: 12px; text-align: center; margin-top: 10px;">
                No registration or online payment required. Pay hotel cash on arrival.
            </p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

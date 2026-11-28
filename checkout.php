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

                <!-- Campus Delivery Area / Building Selection -->
                <div class="form-group">
                    <label class="form-label" for="campus_location_preset">Delivery Location on Campus <span class="required">*</span></label>
                    <select id="campus_location_preset" class="form-control" required onchange="updateDeliveryLocation()">
                        <option value="">-- Select Your Hostel or University Building --</option>
                        
                        <optgroup label="🏢 Boys Hostels">
                            <option value="Boys Hostel - Villa 1">Boys Hostel - Villa 1</option>
                            <option value="Boys Hostel - Villa 2">Boys Hostel - Villa 2</option>
                            <option value="Boys Hostel - Villa 3">Boys Hostel - Villa 3</option>
                            <option value="Boys Hostel - Villa 4">Boys Hostel - Villa 4</option>
                            <option value="Boys Hostel - Villa 5">Boys Hostel - Villa 5</option>
                            <option value="New Boys Hostel (Main Campus)">New Boys Hostel (Main Campus)</option>
                        </optgroup>
                        
                        <optgroup label="🏡 Girls Hostels">
                            <option value="Girls Hostel - Villa 1">Girls Hostel - Villa 1</option>
                            <option value="Girls Hostel - Villa 2">Girls Hostel - Villa 2</option>
                            <option value="Girls Hostel - Villa 3">Girls Hostel - Villa 3</option>
                            <option value="Girls Hostel - Villa 4">Girls Hostel - Villa 4</option>
                            <option value="Girls Hostel - Villa 5">Girls Hostel - Villa 5</option>
                            <option value="New Girls Hostel (Main Campus)">New Girls Hostel (Main Campus)</option>
                        </optgroup>

                        <optgroup label="🎓 Faculties & Academic Departments">
                            <option value="Faculty of Applied Sciences (FAS) - Computer Science & Math">Faculty of Applied Sciences (FAS) - Computer Science & Math</option>
                            <option value="Faculty of Applied Sciences (FAS) - Physical & Chemical Sciences">Faculty of Applied Sciences (FAS) - Physical & Chemical Sciences</option>
                            <option value="Faculty of Applied Sciences (FAS) - Biological Sciences">Faculty of Applied Sciences (FAS) - Biological Sciences</option>
                            <option value="Faculty of Engineering (FE) - Civil & Mechanical">Faculty of Engineering (FE) - Civil & Mechanical</option>
                            <option value="Faculty of Engineering (FE) - Electrical & Computer Eng">Faculty of Engineering (FE) - Electrical & Computer Eng</option>
                            <option value="Faculty of Technology (FT) - ICT & Technology Building">Faculty of Technology (FT) - ICT & Technology Building</option>
                            <option value="Faculty of Technology (FT) - Biosystems Technology (BST)">Faculty of Technology (FT) - Biosystems Technology (BST)</option>
                            <option value="Faculty of Management & Commerce (FMC) - Main Complex">Faculty of Management & Commerce (FMC) - Main Complex</option>
                            <option value="Faculty of Arts & Culture (FAC) - Main Complex">Faculty of Arts & Culture (FAC) - Main Complex</option>
                            <option value="Faculty of Islamic Studies & Arabic Language (FIA)">Faculty of Islamic Studies & Arabic Language (FIA)</option>
                        </optgroup>

                        <optgroup label="📍 Campus Landmarks & Common Areas">
                            <option value="SEUSL Main Gate Entrance">SEUSL Main Gate Entrance</option>
                            <option value="University Library & IT Center">University Library & IT Center</option>
                            <option value="Student Welfare / Canteen Area">Student Welfare / Canteen Area</option>
                            <option value="Administration Building (Senate)">Administration Building (Senate)</option>
                            <option value="University Staff / Guest Quarters">University Staff / Guest Quarters</option>
                        </optgroup>

                        <optgroup label="✏️ Other">
                            <option value="custom">Other / Custom Location</option>
                        </optgroup>
                    </select>
                    <span class="form-hint">Choose your hostel villa, department, or university building</span>
                </div>

                <!-- Room / Floor / Specific Landmark Details -->
                <div class="form-group" id="room_details_group">
                    <label class="form-label" for="room_details">Room Number / Floor / Specific Spot <span class="required">*</span></label>
                    <input type="text" id="room_details" class="form-control" placeholder="e.g. Room 204, 2nd Floor, or Near Front Porch" required oninput="updateDeliveryLocation()">
                    <span class="form-hint">Helps the hotel delivery person find your exact room or spot</span>
                </div>

                <!-- Custom location input (if 'custom' selected) -->
                <div class="form-group" id="custom_location_group" style="display: none;">
                    <label class="form-label" for="custom_location">Specify Location <span class="required">*</span></label>
                    <input type="text" id="custom_location" class="form-control" placeholder="e.g. Private boarding near Oluvil Main Road" oninput="updateDeliveryLocation()">
                </div>

                <!-- Hidden consolidated delivery location submitted to backend -->
                <input type="hidden" id="delivery_location" name="delivery_location" value="">

                <script>
                function updateDeliveryLocation() {
                    const preset = document.getElementById('campus_location_preset').value;
                    const room = document.getElementById('room_details').value.trim();
                    const customInput = document.getElementById('custom_location');
                    const customVal = customInput.value.trim();
                    const hiddenLoc = document.getElementById('delivery_location');
                    const customGroup = document.getElementById('custom_location_group');

                    if (preset === 'custom') {
                        customGroup.style.display = 'block';
                        customInput.required = true;
                        hiddenLoc.value = customVal ? (room ? customVal + ' (' + room + ')' : customVal) : '';
                    } else {
                        customGroup.style.display = 'none';
                        customInput.required = false;
                        hiddenLoc.value = preset ? (room ? preset + ' (' + room + ')' : preset) : '';
                    }
                }
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('checkout-form');
                    if (form) {
                        form.addEventListener('submit', function() {
                            updateDeliveryLocation();
                        });
                    }
                });
                </script>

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

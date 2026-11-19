<?php
/**
 * SEU FoodLink - Hotel Delivery Management Page
 */
$pageTitle = "Delivery Management";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/functions.php';

$orderModel = new Order($pdo);
$deliveryOrders = $orderModel->getDeliveryOrders($currentHotelId);

$readyOrders     = [];
$outOrders       = [];
$deliveredOrders = [];

foreach ($deliveryOrders as $ord) {
    if ($ord['order_status'] === 'ready') {
        $readyOrders[] = $ord;
    } elseif ($ord['order_status'] === 'out_for_delivery') {
        $outOrders[] = $ord;
    } elseif ($ord['order_status'] === 'delivered') {
        $deliveredOrders[] = $ord;
    }
}

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="margin-bottom: 24px;">
    <h1 style="font-size: 24px;">Delivery Management</h1>
    <p class="text-muted" style="font-size: 14px;">Dispatch orders, call students upon arrival, and complete campus deliveries</p>
</div>

<!-- 3-Column Board (Mobile Stacks, Desktop Columns) -->
<div class="delivery-columns-grid">
    
    <!-- Column 1: Ready for Delivery -->
    <div class="delivery-column">
        <div class="delivery-column-header">
            <span class="column-title" style="color: var(--color-warning);">📦 Ready for Delivery</span>
            <span class="column-count"><?= count($readyOrders) ?></span>
        </div>

        <?php if (empty($readyOrders)): ?>
            <p class="text-muted" style="font-size: 13px; text-align: center; padding: 20px 0;">
                No orders waiting for delivery.
            </p>
        <?php else: ?>
            <?php foreach ($readyOrders as $ord): ?>
                <div class="card" style="padding: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span class="order-ref-num" style="font-size: 14px;"><?= h($ord['order_number']) ?></span>
                        <span class="badge status-ready"><span class="badge-dot"></span> Ready</span>
                    </div>

                    <div style="font-size: 14px; margin-bottom: 10px;">
                        <strong><?= h($ord['customer_name']) ?></strong>
                        <div style="margin: 2px 0;">
                            <a href="tel:<?= formatPhoneLink($ord['customer_phone']) ?>" class="customer-call-btn">
                                📞 <?= h($ord['customer_phone']) ?>
                            </a>
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-top: 4px;">
                            📍 <?= h($ord['delivery_location']) ?>
                        </p>
                        <div style="font-weight: 700; color: var(--color-primary); margin-top: 6px;">
                            <?= formatPrice($ord['total_amount']) ?> (Cash)
                        </div>
                    </div>

                    <form action="<?= url('controllers/OrderController.php') ?>" method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update-status">
                        <input type="hidden" name="order_id" value="<?= $ord['order_id'] ?>">
                        <input type="hidden" name="new_status" value="out_for_delivery">
                        <input type="hidden" name="redirect_to" value="<?= url('hotel/deliveries.php') ?>">
                        <button type="submit" class="btn btn-sm btn-primary btn-block" style="background-color: #7C3AED; border-color: #7C3AED;">
                            🛵 Hand to Delivery Person &rarr;
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Column 2: Out for Delivery -->
    <div class="delivery-column">
        <div class="delivery-column-header">
            <span class="column-title" style="color: #7C3AED;">🛵 Out for Delivery</span>
            <span class="column-count"><?= count($outOrders) ?></span>
        </div>

        <?php if (empty($outOrders)): ?>
            <p class="text-muted" style="font-size: 13px; text-align: center; padding: 20px 0;">
                No orders currently in transit.
            </p>
        <?php else: ?>
            <?php foreach ($outOrders as $ord): ?>
                <div class="card" style="padding: 16px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span class="order-ref-num" style="font-size: 14px;"><?= h($ord['order_number']) ?></span>
                        <span class="badge status-out-for-delivery"><span class="badge-dot"></span> On The Way</span>
                    </div>

                    <div style="font-size: 14px; margin-bottom: 10px;">
                        <strong><?= h($ord['customer_name']) ?></strong>
                        <div style="margin: 2px 0;">
                            <a href="tel:<?= formatPhoneLink($ord['customer_phone']) ?>" class="customer-call-btn">
                                📞 Call Customer: <?= h($ord['customer_phone']) ?>
                            </a>
                        </div>
                        <p class="text-muted" style="font-size: 12px; margin-top: 4px;">
                            📍 <?= h($ord['delivery_location']) ?>
                        </p>
                        <div style="font-weight: 700; color: var(--color-primary); margin-top: 6px;">
                            Collect: <?= formatPrice($ord['total_amount']) ?> (Cash)
                        </div>
                    </div>

                    <form action="<?= url('controllers/OrderController.php') ?>" method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update-status">
                        <input type="hidden" name="order_id" value="<?= $ord['order_id'] ?>">
                        <input type="hidden" name="new_status" value="delivered">
                        <input type="hidden" name="redirect_to" value="<?= url('hotel/deliveries.php') ?>">
                        <button type="submit" class="btn btn-sm btn-success btn-block" onclick="return confirm('Confirm order delivered and cash collected?');">
                            ✓ Mark Delivered
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Column 3: Recently Delivered -->
    <div class="delivery-column">
        <div class="delivery-column-header">
            <span class="column-title" style="color: var(--color-success);">✅ Recently Delivered</span>
            <span class="column-count"><?= count($deliveredOrders) ?></span>
        </div>

        <?php if (empty($deliveredOrders)): ?>
            <p class="text-muted" style="font-size: 13px; text-align: center; padding: 20px 0;">
                No delivered orders yet.
            </p>
        <?php else: ?>
            <?php foreach (array_slice($deliveredOrders, 0, 10) as $ord): ?>
                <div class="card" style="padding: 16px; opacity: 0.9;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                        <span class="order-ref-num" style="font-size: 14px;"><?= h($ord['order_number']) ?></span>
                        <span class="badge status-delivered"><span class="badge-dot"></span> Delivered</span>
                    </div>

                    <div style="font-size: 13px;">
                        <div>Customer: <strong><?= h($ord['customer_name']) ?></strong></div>
                        <div class="text-muted">Location: <?= h($ord['delivery_location']) ?></div>
                        <div style="font-weight: 600; color: var(--color-success); margin-top: 4px;">
                            Paid: <?= formatPrice($ord['total_amount']) ?>
                        </div>
                        <div class="text-muted" style="font-size: 11px; margin-top: 4px;">
                            Completed: <?= date('h:i A - M d', strtotime($ord['updated_at'])) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

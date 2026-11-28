<?php
/**
 * SEU FoodLink - Student Order Tracking Page
 */
$pageTitle = "Track Your Order Status";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Order.php';
require_once __DIR__ . '/includes/functions.php';

$orderModel = new Order($pdo);

$orderNumber   = trim($_POST['order_number'] ?? $_GET['order_number'] ?? '');
$customerPhone = trim($_POST['customer_phone'] ?? $_POST['phone'] ?? $_GET['customer_phone'] ?? $_GET['phone'] ?? '');

$trackedOrder = null;
$orderItems   = [];
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || (!empty($orderNumber) && !empty($customerPhone))) {
    if (empty($orderNumber) || empty($customerPhone)) {
        $errorMessage = "Please enter both your Order Number and Mobile Number.";
    } else {
        $trackedOrder = $orderModel->trackOrder($orderNumber, $customerPhone);
        if ($trackedOrder) {
            $orderItems = $orderModel->getOrderItems($trackedOrder['order_id']);
        } else {
            $errorMessage = "No order found matching this Order Number and Mobile Number. Please check your details.";
        }
    }
}

// Order timeline steps definition
$statusFlow = [
    'pending'          => 1,
    'accepted'         => 2,
    'preparing'        => 3,
    'ready'            => 4,
    'out_for_delivery' => 5,
    'delivered'        => 6,
];

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px; max-width: 760px;">
    <!-- Page Header -->
    <div style="margin-bottom: 24px; text-align: center;">
        <h1 style="font-size: 26px; margin-bottom: 6px;">Track Your Campus Food Order</h1>
        <p class="text-muted" style="font-size: 14px;">Enter your order number and the mobile number you used during checkout</p>
    </div>

    <!-- Search Form Card -->
    <div class="card" style="padding: 24px; margin-bottom: 32px;">
        <form action="<?= url('track-order.php') ?>" method="POST" data-validate>
            <div style="display: grid; grid-template-columns: 1fr; gap: 16px;">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label" for="order_number">Order Number <span class="required">*</span></label>
                    <input type="text" id="order_number" name="order_number" class="form-control" placeholder="e.g. SEU-20261119-00125" value="<?= h($orderNumber) ?>" required>
                </div>

                <div class="form-group" style="margin: 0;">
                    <label class="form-label" for="customer_phone">Mobile Number <span class="required">*</span></label>
                    <input type="tel" id="customer_phone" name="customer_phone" class="form-control" placeholder="e.g. 0771234567" value="<?= h($customerPhone) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    Check Order Status &rarr;
                </button>
            </div>
        </form>
    </div>

    <?php if ($errorMessage): ?>
        <div class="alert alert-error">
            <span class="alert-icon">⚠️</span>
            <span class="alert-text"><?= h($errorMessage) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($trackedOrder): ?>
        <?php
            $currentStatus = $trackedOrder['order_status'];
            $currentLevel  = $statusFlow[$currentStatus] ?? 0;
            $isTerminalBad = in_array($currentStatus, ['rejected', 'cancelled']);
        ?>

        <!-- Tracking Results Card -->
        <div class="card" style="padding: 28px; margin-bottom: 32px;">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 12px; padding-bottom: 16px; border-bottom: 1px solid var(--color-border); margin-bottom: 24px;">
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: var(--color-text-secondary); text-transform: uppercase;">ORDER DETAILS</span>
                    <h2 style="font-size: 22px; color: var(--color-primary); font-family: monospace; margin: 4px 0;">
                        <?= h($trackedOrder['order_number']) ?>
                    </h2>
                    <p class="text-muted" style="font-size: 13px;">Placed on <?= date('M d, Y - h:i A', strtotime($trackedOrder['created_at'])) ?></p>
                </div>

                <div style="text-align: right;">
                    <span class="badge <?= getStatusClass($currentStatus) ?>" style="font-size: 13px; padding: 6px 14px;">
                        <span class="badge-dot"></span> <?= getStatusLabel($currentStatus) ?>
                    </span>
                </div>
            </div>

            <!-- Hotel Call Info -->
            <div style="background-color: var(--color-surface-muted); border-radius: var(--radius-md); padding: 16px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <strong style="font-size: 15px;"><?= h($trackedOrder['hotel_name']) ?></strong>
                    <p class="text-muted" style="font-size: 13px; margin-top: 2px;">Delivery to: <?= h($trackedOrder['delivery_location']) ?></p>
                </div>
                <a href="tel:<?= formatPhoneLink($trackedOrder['hotel_phone']) ?>" class="btn btn-outline btn-sm" style="border-radius: var(--radius-full);">
                    📞 Call Hotel (<?= h($trackedOrder['hotel_phone']) ?>)
                </a>
            </div>

            <!-- Visual Progress Timeline -->
            <?php if ($isTerminalBad): ?>
                <div class="alert alert-error" style="margin-bottom: 24px;">
                    <span class="alert-icon">⚠️</span>
                    <span class="alert-text">
                        <strong>Order <?= ucfirst($currentStatus) ?>:</strong> The hotel was unable to fulfill this order. Please call the hotel directly or place a new order.
                    </span>
                </div>
            <?php else: ?>
                <div class="tracking-timeline">
                    <!-- Step 1: Received -->
                    <div class="timeline-step <?= $currentLevel >= 1 ? ($currentLevel > 1 ? 'completed' : 'current') : '' ?>">
                        <div class="timeline-node"><?= $currentLevel > 1 ? '✓' : '1' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Order Received</h4>
                            <p class="timeline-desc">Order has been forwarded to <?= h($trackedOrder['hotel_name']) ?>.</p>
                        </div>
                    </div>

                    <!-- Step 2: Accepted -->
                    <div class="timeline-step <?= $currentLevel >= 2 ? ($currentLevel > 2 ? 'completed' : 'current') : '' ?>">
                        <div class="timeline-node"><?= $currentLevel > 2 ? '✓' : '2' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Order Accepted</h4>
                            <p class="timeline-desc">The restaurant confirmed your order.</p>
                        </div>
                    </div>

                    <!-- Step 3: Preparing -->
                    <div class="timeline-step <?= $currentLevel >= 3 ? ($currentLevel > 3 ? 'completed' : 'current') : '' ?>">
                        <div class="timeline-node"><?= $currentLevel > 3 ? '✓' : '3' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Food is Being Prepared</h4>
                            <p class="timeline-desc">Your meals are freshly being cooked.</p>
                        </div>
                    </div>

                    <!-- Step 4: Ready -->
                    <div class="timeline-step <?= $currentLevel >= 4 ? ($currentLevel > 4 ? 'completed' : 'current') : '' ?>">
                        <div class="timeline-node"><?= $currentLevel > 4 ? '✓' : '4' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Ready for Delivery</h4>
                            <p class="timeline-desc">Packed and awaiting dispatch.</p>
                        </div>
                    </div>

                    <!-- Step 5: Out for Delivery -->
                    <div class="timeline-step <?= $currentLevel >= 5 ? ($currentLevel > 5 ? 'completed' : 'current') : '' ?>">
                        <div class="timeline-node"><?= $currentLevel > 5 ? '✓' : '5' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Out for Delivery</h4>
                            <p class="timeline-desc">On the way to <?= h($trackedOrder['delivery_location']) ?>.</p>
                        </div>
                    </div>

                    <!-- Step 6: Delivered -->
                    <div class="timeline-step <?= $currentLevel >= 6 ? 'completed' : '' ?>">
                        <div class="timeline-node"><?= $currentLevel >= 6 ? '✓' : '6' ?></div>
                        <div class="timeline-info">
                            <h4 class="timeline-title">Delivered</h4>
                            <p class="timeline-desc">Enjoy your meal!</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Ordered Items Breakdown -->
            <div style="border-top: 1px solid var(--color-border); padding-top: 20px; margin-top: 16px;">
                <h4 style="font-size: 15px; margin-bottom: 12px;">Items Ordered</h4>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <?php foreach ($orderItems as $item): ?>
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span><?= h($item['item_name']) ?> <span class="text-muted">&times; <?= $item['quantity'] ?></span></span>
                            <strong><?= formatPrice($item['subtotal']) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="summary-row total-row" style="margin-top: 16px;">
                    <span>Total Amount (Cash on Delivery)</span>
                    <span><?= formatPrice($trackedOrder['total_amount']) ?></span>
                </div>
            </div>

            <div style="margin-top: 24px; text-align: center;">
                <button type="button" class="btn btn-outline btn-sm" onclick="window.location.reload();">
                    🔄 Refresh Status
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

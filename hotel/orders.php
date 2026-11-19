<?php
/**
 * SEU FoodLink - Hotel Order Management Page
 */
$pageTitle = "Order Management";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/functions.php';

$orderModel = new Order($pdo);

$selectedStatus = $_GET['status'] ?? 'all';
$validStatuses  = ['pending', 'accepted', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'rejected', 'cancelled'];

$statusFilter = in_array($selectedStatus, $validStatuses) ? $selectedStatus : null;
$orders       = $orderModel->getByHotel($currentHotelId, $statusFilter);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
    <div>
        <h1 style="font-size: 24px;">Order Management</h1>
        <p class="text-muted" style="font-size: 14px;">Review incoming orders, accept or reject, and track kitchen preparation</p>
    </div>
</div>

<!-- Order Status Filter Tabs -->
<div class="order-tabs-scroll">
    <a href="<?= url('hotel/orders.php?status=all') ?>" class="order-tab-link <?= $selectedStatus === 'all' ? 'active' : '' ?>">
        All Orders
    </a>
    <a href="<?= url('hotel/orders.php?status=pending') ?>" class="order-tab-link <?= $selectedStatus === 'pending' ? 'active' : '' ?>">
        Pending
    </a>
    <a href="<?= url('hotel/orders.php?status=accepted') ?>" class="order-tab-link <?= $selectedStatus === 'accepted' ? 'active' : '' ?>">
        Accepted
    </a>
    <a href="<?= url('hotel/orders.php?status=preparing') ?>" class="order-tab-link <?= $selectedStatus === 'preparing' ? 'active' : '' ?>">
        Preparing
    </a>
    <a href="<?= url('hotel/orders.php?status=ready') ?>" class="order-tab-link <?= $selectedStatus === 'ready' ? 'active' : '' ?>">
        Ready for Delivery
    </a>
    <a href="<?= url('hotel/orders.php?status=out_for_delivery') ?>" class="order-tab-link <?= $selectedStatus === 'out_for_delivery' ? 'active' : '' ?>">
        Out for Delivery
    </a>
    <a href="<?= url('hotel/orders.php?status=delivered') ?>" class="order-tab-link <?= $selectedStatus === 'delivered' ? 'active' : '' ?>">
        Delivered
    </a>
    <a href="<?= url('hotel/orders.php?status=rejected') ?>" class="order-tab-link <?= $selectedStatus === 'rejected' ? 'active' : '' ?>">
        Rejected
    </a>
</div>

<?php if (empty($orders)): ?>
    <div class="card" style="padding: 60px 24px; text-align: center;">
        <div style="font-size: 40px; margin-bottom: 12px;">📋</div>
        <h3 style="font-size: 18px; margin-bottom: 6px;">No orders found</h3>
        <p class="text-muted" style="font-size: 14px;">
            <?= $selectedStatus === 'all' ? 'Your restaurant has not received any orders yet.' : "There are no orders with status '" . getStatusLabel($selectedStatus) . "'." ?>
        </p>
    </div>
<?php else: ?>
    <!-- Mobile & Desktop Responsive Order Cards -->
    <div class="order-card-list">
        <?php foreach ($orders as $order): ?>
            <?php $items = $orderModel->getOrderItems($order['order_id']); ?>
            <div class="hotel-order-card">
                <!-- Card Header -->
                <div class="hotel-order-header">
                    <div>
                        <span class="order-ref-num"><?= h($order['order_number']) ?></span>
                        <div class="order-time">
                            🕒 Placed: <?= date('M d, Y - h:i A', strtotime($order['created_at'])) ?>
                        </div>
                    </div>
                    <span class="badge <?= getStatusClass($order['order_status']) ?>" style="font-size: 13px;">
                        <span class="badge-dot"></span> <?= getStatusLabel($order['order_status']) ?>
                    </span>
                </div>

                <!-- Customer Info -->
                <div class="order-customer-info">
                    <div>
                        <span class="text-muted" style="font-size: 12px;">Customer:</span>
                        <strong style="display: block; font-size: 15px;"><?= h($order['customer_name']) ?></strong>
                        <a href="tel:<?= formatPhoneLink($order['customer_phone']) ?>" class="customer-call-btn" style="margin-top: 4px;">
                            📞 Call: <?= h($order['customer_phone']) ?>
                        </a>
                    </div>
                    <div>
                        <span class="text-muted" style="font-size: 12px;">Delivery Location:</span>
                        <p style="font-weight: 500; margin-top: 2px;">
                            📍 <?= h($order['delivery_location']) ?>
                        </p>
                    </div>
                </div>

                <!-- Items Preview -->
                <div class="order-items-preview">
                    <?php foreach ($items as $item): ?>
                        <div class="preview-line-item">
                            <span><?= h($item['item_name']) ?> &times; <?= $item['quantity'] ?></span>
                            <span><?= formatPrice($item['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div style="border-top: 1px dashed var(--color-border); margin-top: 8px; padding-top: 6px; display: flex; justify-content: space-between; font-weight: 700; color: var(--color-primary);">
                        <span>Total Payable (Cash):</span>
                        <span><?= formatPrice($order['total_amount']) ?></span>
                    </div>
                </div>

                <!-- Action Workflow Buttons -->
                <div class="order-actions-bar">
                    <!-- Pending Actions: Accept or Reject -->
                    <?php if ($order['order_status'] === 'pending'): ?>
                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="rejected">
                            <button type="submit" class="btn btn-sm btn-outline" style="color: var(--color-danger); border-color: #FECACA;" onclick="return confirm('Are you sure you want to reject this order?');">
                                Reject Order
                            </button>
                        </form>

                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="accepted">
                            <button type="submit" class="btn btn-sm btn-success">
                                ✓ Accept Order
                            </button>
                        </form>
                    <?php elseif ($order['order_status'] === 'accepted'): ?>
                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="preparing">
                            <button type="submit" class="btn btn-sm btn-primary">
                                🍳 Start Preparing Food
                            </button>
                        </form>
                    <?php elseif ($order['order_status'] === 'preparing'): ?>
                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="ready">
                            <button type="submit" class="btn btn-sm btn-primary" style="background-color: var(--color-warning); border-color: var(--color-warning);">
                                📦 Mark Ready for Delivery
                            </button>
                        </form>
                    <?php elseif ($order['order_status'] === 'ready'): ?>
                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="out_for_delivery">
                            <button type="submit" class="btn btn-sm btn-primary" style="background-color: #7C3AED; border-color: #7C3AED;">
                                🛵 Dispatch / Out for Delivery
                            </button>
                        </form>
                    <?php elseif ($order['order_status'] === 'out_for_delivery'): ?>
                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update-status">
                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                            <input type="hidden" name="new_status" value="delivered">
                            <button type="submit" class="btn btn-sm btn-success">
                                ✓ Mark as Delivered
                            </button>
                        </form>
                    <?php endif; ?>

                    <a href="<?= url('hotel/order-details.php?id=' . $order['order_id']) ?>" class="btn btn-sm btn-outline">
                        View Details
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

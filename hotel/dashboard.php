<?php
/**
 * SEU FoodLink - Hotel Dashboard Overview
 */
$pageTitle = "Dashboard Overview";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../includes/functions.php';

$hotelModel = new Hotel($pdo);
$orderModel = new Order($pdo);
$menuModel  = new MenuItem($pdo);

$stats        = $hotelModel->getDashboardStats($currentHotelId);
$recentOrders = $orderModel->getRecentOrders($currentHotelId, 8);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<!-- Welcome Banner -->
<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 24px;">Restaurant Dashboard</h1>
        <p class="text-muted" style="font-size: 14px;">Welcome back, <?= h($currentHotel['owner_name']) ?>! Here is your daily order and menu overview.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?= url('hotel/add-menu.php') ?>" class="btn btn-primary btn-sm">
            + Add New Food
        </a>
        <a href="<?= url('hotel/orders.php') ?>" class="btn btn-outline btn-sm">
            Manage Orders &rarr;
        </a>
    </div>
</div>

<!-- Order & Menu KPI Summary Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-label">Pending Orders</span>
        <span class="stat-value warning"><?= $stats['pending_orders'] ?></span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Preparing</span>
        <span class="stat-value info"><?= $stats['preparing_orders'] ?></span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Ready for Delivery</span>
        <span class="stat-value primary"><?= $stats['ready_orders'] ?></span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Delivered Orders</span>
        <span class="stat-value success"><?= $stats['delivered_orders'] ?></span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Available Menu Items</span>
        <span class="stat-value"><?= $stats['available_items'] ?></span>
    </div>

    <div class="stat-card">
        <span class="stat-label">Sold Out Items</span>
        <span class="stat-value" style="color: var(--color-danger);"><?= $stats['sold_out_items'] ?></span>
    </div>
</div>

<!-- Recent Orders Section -->
<div class="card" style="margin-bottom: 32px;">
    <div class="card-header">
        <h2 style="font-size: 18px;">Recent Incoming Orders</h2>
        <a href="<?= url('hotel/orders.php') ?>" class="text-primary" style="font-size: 13px; font-weight: 600;">View All Orders &rarr;</a>
    </div>

    <?php if (empty($recentOrders)): ?>
        <div style="padding: 40px; text-align: center;">
            <p class="text-muted">No orders received yet.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Delivery Spot</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>
                                <a href="<?= url('hotel/order-details.php?id=' . $order['order_id']) ?>" style="font-family: monospace; font-weight: 700; color: var(--color-primary);">
                                    <?= h($order['order_number']) ?>
                                </a>
                                <div style="font-size: 11px; color: var(--color-text-secondary);">
                                    <?= date('h:i A', strtotime($order['created_at'])) ?>
                                </div>
                            </td>
                            <td><strong><?= h($order['customer_name']) ?></strong></td>
                            <td>
                                <a href="tel:<?= formatPhoneLink($order['customer_phone']) ?>" class="customer-call-btn">
                                    📞 <?= h($order['customer_phone']) ?>
                                </a>
                            </td>
                            <td><span style="font-size: 13px;"><?= h($order['delivery_location']) ?></span></td>
                            <td><strong style="color: var(--color-primary);"><?= formatPrice($order['total_amount']) ?></strong></td>
                            <td>
                                <span class="badge <?= getStatusClass($order['order_status']) ?>">
                                    <span class="badge-dot"></span> <?= getStatusLabel($order['order_status']) ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <?php if ($order['order_status'] === 'pending'): ?>
                                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display:inline;">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="update-status">
                                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                            <input type="hidden" name="new_status" value="accepted">
                                            <input type="hidden" name="redirect_to" value="<?= url('hotel/dashboard.php') ?>">
                                            <button type="submit" class="btn btn-sm btn-success">Accept</button>
                                        </form>
                                    <?php elseif ($order['order_status'] === 'accepted'): ?>
                                        <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display:inline;">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="update-status">
                                            <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                            <input type="hidden" name="new_status" value="preparing">
                                            <input type="hidden" name="redirect_to" value="<?= url('hotel/dashboard.php') ?>">
                                            <button type="submit" class="btn btn-sm btn-primary">Start Prep</button>
                                        </form>
                                    <?php endif; ?>

                                    <a href="<?= url('hotel/order-details.php?id=' . $order['order_id']) ?>" class="btn btn-sm btn-outline">
                                        Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

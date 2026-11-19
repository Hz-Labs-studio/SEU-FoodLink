<?php
/**
 * SEU FoodLink - Hotel Order Details Page
 */
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/functions.php';

$orderModel = new Order($pdo);

$orderId = intval($_GET['id'] ?? 0);
$order   = $orderModel->findByIdAndHotel($orderId, $currentHotelId);

if (!$order) {
    setFlashMessage('error', 'Order not found or you do not have permission to view it.');
    redirect('hotel/orders.php');
}

$orderItems = $orderModel->getOrderItems($orderId);
$allowedTransitions = getAllowedTransitions($order['order_status']);
$pageTitle = "Order " . $order['order_number'];

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="max-width: 760px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="<?= url('hotel/orders.php') ?>" class="text-muted" style="font-size: 13px;">&larr; Back to Orders List</a>
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 8px;">
            <div>
                <h1 style="font-size: 24px; font-family: monospace; color: var(--color-primary);"><?= h($order['order_number']) ?></h1>
                <p class="text-muted" style="font-size: 13px;">
                    Received on <?= date('M d, Y - h:i A', strtotime($order['created_at'])) ?>
                </p>
            </div>
            <span class="badge <?= getStatusClass($order['order_status']) ?>" style="font-size: 14px; padding: 6px 16px;">
                <span class="badge-dot"></span> <?= getStatusLabel($order['order_status']) ?>
            </span>
        </div>
    </div>

    <!-- Status Advance Card -->
    <?php if (!empty($allowedTransitions)): ?>
        <div class="card" style="padding: 20px; margin-bottom: 24px; background: #FFF7ED; border-color: #FED7AA;">
            <form action="<?= url('controllers/OrderController.php') ?>" method="POST" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="update-status">
                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                <input type="hidden" name="redirect_to" value="<?= url('hotel/order-details.php?id=' . $order['order_id']) ?>">

                <div>
                    <strong style="color: var(--color-primary-dark); font-size: 15px;">Update Order Status:</strong>
                    <p class="text-muted" style="font-size: 12px; margin-top: 2px;">Advance this order to its next phase</p>
                </div>

                <div style="display: flex; gap: 8px; align-items: center;">
                    <select name="new_status" class="form-control" style="width: auto; min-width: 180px;" required>
                        <?php foreach ($allowedTransitions as $nextStatus): ?>
                            <option value="<?= $nextStatus ?>">
                                <?= getStatusLabel($nextStatus) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm">
                        Apply Update
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <!-- Customer Information Card -->
    <div class="card" style="padding: 24px; margin-bottom: 24px;">
        <h2 style="font-size: 16px; margin-bottom: 16px; border-bottom: 1px solid var(--color-border); padding-bottom: 8px;">
            Customer & Delivery Details
        </h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div>
                <span class="text-muted" style="font-size: 12px;">Customer Name</span>
                <strong style="display: block; font-size: 15px; margin-top: 2px;"><?= h($order['customer_name']) ?></strong>
            </div>

            <div>
                <span class="text-muted" style="font-size: 12px;">Telephone Contact</span>
                <div style="margin-top: 2px;">
                    <a href="tel:<?= formatPhoneLink($order['customer_phone']) ?>" class="customer-call-btn" style="font-size: 15px;">
                        📞 <?= h($order['customer_phone']) ?>
                    </a>
                </div>
            </div>

            <div>
                <span class="text-muted" style="font-size: 12px;">Campus Location</span>
                <p style="font-weight: 500; font-size: 14px; margin-top: 2px;">
                    📍 <?= h($order['delivery_location']) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Items Breakdown Card -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h2 style="font-size: 16px;">Ordered Dishes & Quantities</h2>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Food Item</th>
                        <th>Unit Price</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td><strong><?= h($item['item_name']) ?></strong></td>
                            <td><?= formatPrice($item['unit_price']) ?></td>
                            <td style="text-align: center; font-weight: 600;"><?= $item['quantity'] ?></td>
                            <td style="text-align: right; font-weight: 700;"><?= formatPrice($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: 600;">Delivery Fee:</td>
                        <td style="text-align: right; color: var(--color-success); font-weight: 700;">Rs. 0.00</td>
                    </tr>
                    <tr style="font-size: 16px; border-top: 2px solid var(--color-border);">
                        <td colspan="3" style="text-align: right; font-weight: 700; color: var(--color-primary);">Total Cash Payable:</td>
                        <td style="text-align: right; font-weight: 800; color: var(--color-primary);"><?= formatPrice($order['total_amount']) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="window.print();">
            🖨️ Print Order Ticket
        </button>
    </div>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

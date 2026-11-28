<?php
/**
 * SEU FoodLink - Order Controller
 * Handles order placement, tracking, and management
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$orderModel = new Order($pdo);
$menuModel  = new MenuItem($pdo);
$hotelModel = new Hotel($pdo);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'place':
        handlePlaceOrder($orderModel, $menuModel, $hotelModel);
        break;
    case 'track':
        handleTrackOrder($orderModel);
        break;
    case 'update-status':
        handleUpdateStatus($orderModel);
        break;
    default:
        redirect('/');
}

function handlePlaceOrder($orderModel, $menuModel, $hotelModel) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/checkout.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request. Please try again.');
        redirect('/checkout.php');
        return;
    }

    // 1. Validate customer details
    $customerData = [
        'customer_name'     => trim($_POST['customer_name'] ?? ''),
        'customer_phone'    => trim($_POST['customer_phone'] ?? ''),
        'delivery_location' => trim($_POST['delivery_location'] ?? ''),
    ];

    $errors = validateCheckout($customerData);

    // 2. Get cart from session
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        $errors[] = "Your cart is empty.";
    }

    if (!empty($errors)) {
        $_SESSION['checkout_errors'] = $errors;
        redirect('/checkout.php');
        return;
    }

    // 3. Verify all items belong to same hotel
    $hotelId = null;
    $orderItems = [];
    $totalAmount = 0;

    foreach ($cart as $itemId => $qty) {
        $item = $menuModel->findById($itemId);
        
        if (!$item) {
            $errors[] = "A menu item is no longer available.";
            break;
        }

        if ($hotelId === null) {
            $hotelId = $item['hotel_id'];
        } elseif ($item['hotel_id'] != $hotelId) {
            $errors[] = "All items must be from the same hotel.";
            break;
        }

        // 4. Check availability
        if (!$item['is_available']) {
            $errors[] = $item['item_name'] . " is currently sold out.";
            continue;
        }

        // 5. Check hotel is accepting orders
        if (!$item['is_accepting_orders']) {
            $errors[] = $item['hotel_name'] . " is not currently accepting orders.";
            break;
        }

        // 6. Validate quantity
        $quantity = intval($qty);
        if ($quantity < 1) {
            $errors[] = "Invalid quantity for " . $item['item_name'];
            continue;
        }

        // Use server-side price (not from browser)
        $subtotal = $item['price'] * $quantity;
        $totalAmount += $subtotal;

        $orderItems[] = [
            'item_id'    => $item['item_id'],
            'item_name'  => $item['item_name'],
            'unit_price' => $item['price'],
            'quantity'   => $quantity,
            'subtotal'   => $subtotal,
        ];
    }

    if (!empty($errors)) {
        $_SESSION['checkout_errors'] = $errors;
        redirect('/checkout.php');
        return;
    }

    // 7. Final hotel check
    $hotel = $hotelModel->findById($hotelId);
    if (!$hotel || !$hotel['is_accepting_orders']) {
        setFlashMessage('error', 'This hotel is not currently accepting orders.');
        redirect('/checkout.php');
        return;
    }

    // 8. Place the order
    try {
        $orderData = [
            'hotel_id'          => $hotelId,
            'customer_name'     => $customerData['customer_name'],
            'customer_phone'    => $customerData['customer_phone'],
            'delivery_location' => $customerData['delivery_location'],
            'total_amount'      => $totalAmount,
        ];

        $result = $orderModel->placeOrder($orderData, $orderItems);

        // Clear cart
        unset($_SESSION['cart']);
        unset($_SESSION['cart_hotel_id']);

        // Store order info for success page
        $_SESSION['last_order'] = [
            'order_number'      => $result['order_number'],
            'customer_name'     => $customerData['customer_name'],
            'customer_phone'    => $customerData['customer_phone'],
            'delivery_location' => $customerData['delivery_location'],
            'total_amount'      => $totalAmount,
            'hotel_name'        => $hotel['hotel_name'],
        ];

        redirect('/order-success.php');
    } catch (Exception $e) {
        error_log("Order placement error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to place order. Please try again.');
        redirect('/checkout.php');
    }
}

function handleTrackOrder($orderModel) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/track-order.php');
        return;
    }

    $orderNumber = trim($_POST['order_number'] ?? '');
    $phone       = trim($_POST['customer_phone'] ?? '');

    if (empty($orderNumber) || empty($phone)) {
        $_SESSION['track_error'] = 'Please enter both your order number and mobile number.';
        redirect('/track-order.php');
        return;
    }

    $order = $orderModel->trackOrder($orderNumber, $phone);

    if ($order) {
        $items = $orderModel->getOrderItems($order['order_id']);
        $_SESSION['tracked_order'] = $order;
        $_SESSION['tracked_items'] = $items;
    } else {
        $_SESSION['track_error'] = 'Order not found. Please check your order number and mobile number.';
    }

    redirect('/track-order.php');
}

function handleUpdateStatus($orderModel) {
    // This action requires hotel authentication
    if (!isset($_SESSION['hotel_id'])) {
        redirect('/login.php');
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/orders.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/orders.php');
        return;
    }

    $orderId   = intval($_POST['order_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';
    $hotelId   = $_SESSION['hotel_id'];

    $validStatuses = ['accepted', 'rejected', 'preparing', 'ready', 'out_for_delivery', 'delivered', 'cancelled'];
    if (!in_array($newStatus, $validStatuses)) {
        setFlashMessage('error', 'Invalid status.');
        redirect('/hotel/orders.php');
        return;
    }

    try {
        $result = $orderModel->updateStatus($orderId, $hotelId, $newStatus);
        if ($result) {
            setFlashMessage('success', 'Order status updated to ' . getStatusLabel($newStatus) . '.');
        } else {
            setFlashMessage('error', 'Invalid status transition.');
        }
    } catch (Exception $e) {
        error_log("Status update error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to update order status.');
    }

    // Redirect back to appropriate page
    $redirectTo = $_POST['redirect_to'] ?? '/hotel/orders.php';
    redirect($redirectTo);
}

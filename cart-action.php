<?php
/**
 * SEU FoodLink - Cart Action Controller
 * 
 * Handles adding, updating, removing, and clearing items from the cart.
 * Supports both AJAX requests and standard POST forms.
 */

session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/includes/functions.php';

$menuModel  = new MenuItem($pdo);
$hotelModel = new Hotel($pdo);

$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
       || (isset($_POST['ajax']) && $_POST['ajax'] === '1');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Ensure cart array exists in session
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        handleAdd($menuModel, $hotelModel, $isAjax);
        break;
    case 'update':
        handleUpdate($isAjax);
        break;
    case 'remove':
        handleRemove($isAjax);
        break;
    case 'clear':
        handleClear($isAjax);
        break;
    case 'get':
        handleGetCart($menuModel, $hotelModel);
        break;
    default:
        redirect('cart.php');
}

/**
 * Add item to cart
 */
function handleAdd($menuModel, $hotelModel, $isAjax) {
    $itemId   = intval($_POST['item_id'] ?? 0);
    $quantity = max(1, intval($_POST['quantity'] ?? 1));
    $forceNew = !empty($_POST['force_new']); // If user explicitly chose to switch hotel

    $item = $menuModel->findById($itemId);
    if (!$item) {
        respond($isAjax, false, 'Food item not found or unavailable.', 'menu.php');
        return;
    }

    // Check food availability
    if (!$item['is_available']) {
        respond($isAjax, false, "Sorry, {$item['item_name']} is currently sold out.", 'hotel.php?id=' . $item['hotel_id']);
        return;
    }

    // Check if hotel is accepting orders
    if (!$item['is_accepting_orders']) {
        respond($isAjax, false, "{$item['hotel_name']} is currently not accepting orders.", 'hotel.php?id=' . $item['hotel_id']);
        return;
    }

    $currentHotelId = $_SESSION['cart_hotel_id'] ?? null;

    // Check one-hotel-per-order rule
    if (!empty($_SESSION['cart']) && $currentHotelId !== null && $currentHotelId != $item['hotel_id']) {
        if (!$forceNew) {
            $existingHotel = $hotelModel->findById($currentHotelId);
            $existingName  = $existingHotel ? $existingHotel['hotel_name'] : 'another hotel';
            $msg = "Your cart contains items from {$existingName}. You can only order from one hotel at a time.";
            
            if ($isAjax) {
                echo json_encode([
                    'success'            => false,
                    'conflict'           => true,
                    'existing_hotel_id'  => $currentHotelId,
                    'existing_hotel_name'=> $existingName,
                    'new_hotel_id'       => $item['hotel_id'],
                    'new_hotel_name'     => $item['hotel_name'],
                    'message'            => $msg
                ]);
                exit;
            } else {
                setFlashMessage('error', $msg);
                redirect('cart.php');
                return;
            }
        } else {
            // User chose to clear previous hotel's items
            $_SESSION['cart'] = [];
        }
    }

    // Set active cart hotel
    $_SESSION['cart_hotel_id'] = $item['hotel_id'];

    // Add or increment quantity
    if (isset($_SESSION['cart'][$itemId])) {
        $_SESSION['cart'][$itemId] += $quantity;
    } else {
        $_SESSION['cart'][$itemId] = $quantity;
    }

    $totalCount = getCartItemCount();
    $msg = "Added {$item['item_name']} to your cart!";

    respond($isAjax, true, $msg, 'cart.php', [
        'cart_count' => $totalCount,
        'item_name'  => $item['item_name'],
        'hotel_name' => $item['hotel_name']
    ]);
}

/**
 * Update quantity of item in cart
 */
function handleUpdate($isAjax) {
    $itemId   = intval($_POST['item_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$itemId]);
    } else {
        $_SESSION['cart'][$itemId] = $quantity;
    }

    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart_hotel_id']);
    }

    $totalCount = getCartItemCount();
    respond($isAjax, true, 'Cart updated.', 'cart.php', ['cart_count' => $totalCount]);
}

/**
 * Remove single item from cart
 */
function handleRemove($isAjax) {
    $itemId = intval($_POST['item_id'] ?? 0);

    if (isset($_SESSION['cart'][$itemId])) {
        unset($_SESSION['cart'][$itemId]);
    }

    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart_hotel_id']);
    }

    $totalCount = getCartItemCount();
    respond($isAjax, true, 'Item removed from cart.', 'cart.php', ['cart_count' => $totalCount]);
}

/**
 * Clear entire cart
 */
function handleClear($isAjax) {
    $_SESSION['cart'] = [];
    unset($_SESSION['cart_hotel_id']);
    respond($isAjax, true, 'Cart cleared.', 'cart.php', ['cart_count' => 0]);
}

/**
 * Return current cart state in JSON
 */
function handleGetCart($menuModel, $hotelModel) {
    header('Content-Type: application/json');
    $cart = $_SESSION['cart'] ?? [];
    $hotelId = $_SESSION['cart_hotel_id'] ?? null;
    $items = [];
    $subtotal = 0;
    $hotel = null;

    if ($hotelId) {
        $hotel = $hotelModel->findById($hotelId);
    }

    foreach ($cart as $id => $qty) {
        $item = $menuModel->findById($id);
        if ($item) {
            $lineTotal = $item['price'] * $qty;
            $subtotal += $lineTotal;
            $items[] = [
                'item_id'    => $item['item_id'],
                'item_name'  => $item['item_name'],
                'price'      => (float)$item['price'],
                'quantity'   => (int)$qty,
                'subtotal'   => $lineTotal,
                'image_path' => getFoodImage($item['image_path']),
            ];
        }
    }

    echo json_encode([
        'success'      => true,
        'cart_count'   => array_sum($cart),
        'hotel'        => $hotel,
        'items'        => $items,
        'subtotal'     => $subtotal,
        'delivery_fee' => 0,
        'total'        => $subtotal,
    ]);
    exit;
}

/**
 * Helper to respond via AJAX JSON or standard redirect
 */
function respond($isAjax, $success, $message, $redirectPath, $extra = []) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message,
        ], $extra));
        exit;
    } else {
        setFlashMessage($success ? 'success' : 'error', $message);
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if (!empty($referer) && strpos($referer, 'cart-action.php') === false) {
            header("Location: " . $referer);
        } else {
            redirect($redirectPath);
        }
        exit;
    }
}

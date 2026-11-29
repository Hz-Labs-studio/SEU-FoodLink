<?php
/**
 * SEU FoodLink - Helper Functions
 * 
 * Reusable utility functions used across the application.
 */

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

// Ensure PHP session is always started before reading or writing $_SESSION
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

// Compute dynamic BASE_URL to support both XAMPP subfolders (e.g. /seu-foodlink/) and Docker root (/)
if (!defined('BASE_URL')) {
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: $_SERVER['DOCUMENT_ROOT']) : '';
    $currentDir = str_replace('\\', '/', realpath(BASE_PATH) ?: BASE_PATH);

    $docRootNorm = strtolower(rtrim($docRoot, '/'));
    $currentDirNorm = strtolower(rtrim($currentDir, '/'));

    if (!empty($docRootNorm) && strpos($currentDirNorm, $docRootNorm) === 0) {
        $subDir = substr($currentDir, strlen($docRoot));
        $baseUrl = '/' . trim(str_replace('\\', '/', $subDir), '/') . '/';
        $baseUrl = str_replace('//', '/', $baseUrl);
        if ($baseUrl === '//') $baseUrl = '/';
    } else {
        $baseUrl = '/';
    }
    define('BASE_URL', $baseUrl);
}

/**
 * Generate full URL based on BASE_URL
 */
function url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . $path;
}

/**
 * Sanitize output to prevent XSS
 */
function h($string) {
    return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a relative or absolute URL
 */
function redirect($path) {
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        $target = $path;
    } else {
        $target = url($path);
    }
    header("Location: " . $target);
    exit;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}

/**
 * Output CSRF token hidden input field
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . h($token) . '">';
}

/**
 * Generate order number from order ID
 * Format: SEU-YYYYMMDD-XXXXX
 */
function generateOrderNumber($orderId) {
    return "SEU-" . date("Ymd") . "-" . str_pad($orderId, 5, "0", STR_PAD_LEFT);
}

/**
 * Format price in Sri Lankan Rupees
 */
function formatPrice($amount) {
    return "Rs. " . number_format((float)$amount, 2);
}

/**
 * Get readable order status label
 */
function getStatusLabel($status) {
    $labels = [
        'pending'          => 'Pending',
        'accepted'         => 'Accepted',
        'rejected'         => 'Rejected',
        'preparing'        => 'Preparing',
        'ready'            => 'Ready for Delivery',
        'out_for_delivery' => 'Out for Delivery',
        'delivered'        => 'Delivered',
        'cancelled'        => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst((string)$status);
}

/**
 * Get CSS class for order status badge
 */
function getStatusClass($status) {
    $classes = [
        'pending'          => 'status-pending',
        'accepted'         => 'status-accepted',
        'rejected'         => 'status-rejected',
        'preparing'        => 'status-preparing',
        'ready'            => 'status-ready',
        'out_for_delivery' => 'status-out-for-delivery',
        'delivered'        => 'status-delivered',
        'cancelled'        => 'status-cancelled',
    ];
    return $classes[$status] ?? 'status-default';
}

/**
 * Get allowed next statuses for order status transitions
 */
function getAllowedTransitions($currentStatus) {
    $transitions = [
        'pending'          => ['accepted', 'rejected'],
        'accepted'         => ['preparing', 'cancelled'],
        'preparing'        => ['ready', 'cancelled'],
        'ready'            => ['out_for_delivery', 'cancelled'],
        'out_for_delivery' => ['delivered'],
        'delivered'        => [],
        'rejected'         => [],
        'cancelled'        => [],
    ];
    return $transitions[$currentStatus] ?? [];
}

/**
 * Check if a status transition is valid
 */
function isValidTransition($currentStatus, $newStatus) {
    $allowed = getAllowedTransitions($currentStatus);
    return in_array($newStatus, $allowed);
}

/**
 * Set a flash message
 */
function setFlashMessage($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Get and clear flash message
 */
function getFlashMessage() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message HTML
 */
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type    = h($flash['type']);
        $message = h($flash['message']);
        $icon = $type === 'success' ? '✓' : ($type === 'error' ? '⚠' : 'ℹ');
        echo "<div class=\"alert alert-{$type}\"><span class=\"alert-icon\">{$icon}</span><span class=\"alert-text\">{$message}</span><button class=\"alert-close\" onclick=\"this.parentElement.remove()\">&times;</button></div>";
    }
}

/**
 * Get meal period label
 */
function getMealPeriodLabel($period) {
    $labels = [
        'breakfast' => 'Breakfast',
        'lunch'     => 'Lunch',
        'dinner'    => 'Dinner',
        'all_day'   => 'All Day',
    ];
    return $labels[$period] ?? ucfirst((string)$period);
}

/**
 * Get category icon emoji with guaranteed fallback (prevents '????' character set corruption)
 */
function getCategoryIcon($categoryName, $rawIcon = '') {
    $rawIcon = trim((string)$rawIcon);
    if (!empty($rawIcon) && strpos($rawIcon, '?') === false) {
        return $rawIcon;
    }

    $name = strtolower(trim((string)$categoryName));
    if (strpos($name, 'rice') !== false) return '🍚';
    if (strpos($name, 'kottu') !== false) return '🥘';
    if (strpos($name, 'biryani') !== false) return '🍛';
    if (strpos($name, 'short') !== false || strpos($name, 'eats') !== false) return '🥟';
    if (strpos($name, 'beverage') !== false || strpos($name, 'drink') !== false || strpos($name, 'tea') !== false) return '🥤';
    if (strpos($name, 'breakfast') !== false || strpos($name, 'hopper') !== false || strpos($name, 'roti') !== false) return '🍳';
    return '🍲';
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    $text = (string)$text;
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Get default food image placeholder or actual path
 */
function getFoodImage($imagePath) {
    if (!empty($imagePath) && file_exists(BASE_PATH . '/' . ltrim($imagePath, '/'))) {
        return url($imagePath);
    }
    return url('assets/images/chicken-rice.jpg');
}

/**
 * Get hotel image
 */
function getHotelImage($imagePath) {
    if (!empty($imagePath) && file_exists(BASE_PATH . '/' . ltrim($imagePath, '/'))) {
        return url($imagePath);
    }
    return url('assets/images/hotel-abc.jpg');
}

/**
 * Format phone number for tel: link
 */
function formatPhoneLink($phone) {
    $clean = preg_replace('/[^0-9+]/', '', (string)$phone);
    if (substr($clean, 0, 1) === '0') {
        $clean = '+94' . substr($clean, 1);
    }
    return $clean;
}

/**
 * Check if current page matches nav link
 */
function isActivePage($page) {
    $currentPage = basename($_SERVER['PHP_SELF'] ?? '');
    return $currentPage === $page ? 'active' : '';
}

/**
 * Total item quantity in cart
 */
function getCartItemCount() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $cart = $_SESSION['cart'] ?? [];
    return array_sum($cart);
}

/**
 * Get hotel ID associated with cart
 */
function getCartHotelId() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['cart_hotel_id'] ?? null;
}

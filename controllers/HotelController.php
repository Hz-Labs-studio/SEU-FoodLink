<?php
/**
 * SEU FoodLink - Hotel Controller
 * Handles hotel profile and settings
 */

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$hotelModel = new Hotel($pdo);
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'update-profile':
        handleUpdateProfile($hotelModel, $currentHotelId);
        break;
    case 'toggle-orders':
        handleToggleOrders($hotelModel, $currentHotelId);
        break;
    default:
        redirect('/hotel/dashboard.php');
}

function handleUpdateProfile($hotelModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/settings.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/settings.php');
        return;
    }

    $data = [
        'hotel_name' => trim($_POST['hotel_name'] ?? ''),
        'owner_name' => trim($_POST['owner_name'] ?? ''),
        'phone'      => trim($_POST['phone'] ?? ''),
        'address'    => trim($_POST['address'] ?? ''),
        'image_path' => null,
    ];

    $errors = [];
    if (empty($data['hotel_name'])) $errors[] = "Hotel name is required.";
    if (empty($data['owner_name'])) $errors[] = "Owner name is required.";

    $err = validatePhone($data['phone']);
    if ($err) $errors[] = $err;

    if (!empty($errors)) {
        $_SESSION['profile_errors'] = $errors;
        redirect('/hotel/settings.php');
        return;
    }

    // Handle restaurant profile photo upload
    if (isset($_FILES['hotel_image']) && $_FILES['hotel_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = handleHotelImageUpload($_FILES['hotel_image'], $hotelId);
        if ($uploaded) {
            $data['image_path'] = $uploaded;
        }
    }

    try {
        $hotelModel->updateProfile($hotelId, $data);
        $_SESSION['hotel_name'] = $data['hotel_name'];
        setFlashMessage('success', 'Profile and restaurant photo updated successfully.');
    } catch (Exception $e) {
        error_log("Profile update error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to update profile.');
    }
    redirect('/hotel/settings.php');
}

/**
 * Handle hotel profile image upload
 */
function handleHotelImageUpload($file, $hotelId) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];
    $allowedTypes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp'];
    $maxSize      = 5 * 1024 * 1024; // 5MB

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        return null;
    }

    if (!empty($file['type']) && !in_array(strtolower($file['type']), $allowedTypes)) {
        return null;
    }

    if ($file['size'] > $maxSize) {
        return null;
    }

    $filename  = 'hotel_' . $hotelId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = BASE_PATH . '/assets/images/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'assets/images/uploads/' . $filename;
    }

    return null;
}

function handleToggleOrders($hotelModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/settings.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/settings.php');
        return;
    }

    $status = intval($_POST['is_accepting_orders'] ?? 0);
    
    try {
        $hotelModel->toggleOrderAccepting($hotelId, $status);
        $statusText = $status ? 'now accepting orders' : 'no longer accepting orders';
        setFlashMessage('success', "Your hotel is $statusText.");
    } catch (Exception $e) {
        setFlashMessage('error', 'Failed to update order status.');
    }
    redirect('/hotel/settings.php');
}

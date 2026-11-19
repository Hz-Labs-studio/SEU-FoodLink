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

    try {
        $hotelModel->updateProfile($hotelId, $data);
        $_SESSION['hotel_name'] = $data['hotel_name'];
        setFlashMessage('success', 'Profile updated successfully.');
    } catch (Exception $e) {
        error_log("Profile update error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to update profile.');
    }
    redirect('/hotel/settings.php');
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

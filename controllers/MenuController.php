<?php
/**
 * SEU FoodLink - Menu Controller
 * Handles menu CRUD operations
 */

require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$menuModel = new MenuItem($pdo);
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        handleAddItem($menuModel, $currentHotelId);
        break;
    case 'edit':
        handleEditItem($menuModel, $currentHotelId);
        break;
    case 'delete':
        handleDeleteItem($menuModel, $currentHotelId);
        break;
    case 'toggle-availability':
        handleToggleAvailability($menuModel, $currentHotelId);
        break;
    default:
        redirect('/hotel/menu.php');
}

function handleAddItem($menuModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/add-menu.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/add-menu.php');
        return;
    }

    $data = [
        'hotel_id'        => $hotelId,
        'category_id'     => intval($_POST['category_id'] ?? 0),
        'item_name'       => trim($_POST['item_name'] ?? ''),
        'description'     => trim($_POST['description'] ?? ''),
        'price'           => floatval($_POST['price'] ?? 0),
        'meal_period'     => $_POST['meal_period'] ?? 'all_day',
        'available_from'  => $_POST['available_from'] ?? null,
        'available_until' => $_POST['available_until'] ?? null,
        'is_available'    => isset($_POST['is_available']) ? 1 : 0,
        'image_path'      => null,
    ];

    $errors = validateMenuItem($data);

    if (!empty($errors)) {
        $_SESSION['menu_errors'] = $errors;
        $_SESSION['menu_data']   = $data;
        redirect('/hotel/add-menu.php');
        return;
    }

    // Handle image upload
    if (isset($_FILES['food_image']) && $_FILES['food_image']['error'] === UPLOAD_ERR_OK) {
        $imagePath = handleImageUpload($_FILES['food_image'], $hotelId);
        if ($imagePath) {
            $data['image_path'] = $imagePath;
        }
    }

    try {
        $menuModel->create($data);
        setFlashMessage('success', 'Menu item added successfully.');
        redirect('/hotel/menu.php');
    } catch (Exception $e) {
        error_log("Add menu error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to add menu item.');
        redirect('/hotel/add-menu.php');
    }
}

function handleEditItem($menuModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/menu.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/menu.php');
        return;
    }

    $itemId = intval($_POST['item_id'] ?? 0);

    // Ownership check
    $existing = $menuModel->findByIdAndHotel($itemId, $hotelId);
    if (!$existing) {
        setFlashMessage('error', 'Menu item not found.');
        redirect('/hotel/menu.php');
        return;
    }

    $data = [
        'category_id'     => intval($_POST['category_id'] ?? 0),
        'item_name'       => trim($_POST['item_name'] ?? ''),
        'description'     => trim($_POST['description'] ?? ''),
        'price'           => floatval($_POST['price'] ?? 0),
        'meal_period'     => $_POST['meal_period'] ?? 'all_day',
        'available_from'  => $_POST['available_from'] ?? null,
        'available_until' => $_POST['available_until'] ?? null,
        'is_available'    => isset($_POST['is_available']) ? 1 : 0,
        'image_path'      => null,
    ];

    $errors = validateMenuItem($data);

    if (!empty($errors)) {
        $_SESSION['menu_errors'] = $errors;
        $_SESSION['menu_data']   = $data;
        redirect('/hotel/edit-menu.php?id=' . $itemId);
        return;
    }

    // Handle image upload
    if (isset($_FILES['food_image']) && $_FILES['food_image']['error'] === UPLOAD_ERR_OK) {
        $imagePath = handleImageUpload($_FILES['food_image'], $hotelId);
        if ($imagePath) {
            $data['image_path'] = $imagePath;
        }
    }

    try {
        $menuModel->update($itemId, $hotelId, $data);
        setFlashMessage('success', 'Menu item updated successfully.');
    } catch (Exception $e) {
        error_log("Edit menu error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to update menu item.');
    }
    redirect('/hotel/menu.php');
}

function handleDeleteItem($menuModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/menu.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/menu.php');
        return;
    }

    $itemId = intval($_POST['item_id'] ?? 0);

    // Ownership check
    $existing = $menuModel->findByIdAndHotel($itemId, $hotelId);
    if (!$existing) {
        setFlashMessage('error', 'Menu item not found.');
        redirect('/hotel/menu.php');
        return;
    }

    try {
        $menuModel->delete($itemId, $hotelId);
        setFlashMessage('success', 'Menu item removed.');
    } catch (Exception $e) {
        error_log("Delete menu error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to remove menu item.');
    }
    redirect('/hotel/menu.php');
}

function handleToggleAvailability($menuModel, $hotelId) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/hotel/menu.php');
        return;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request.');
        redirect('/hotel/menu.php');
        return;
    }

    $itemId = intval($_POST['item_id'] ?? 0);

    try {
        $menuModel->toggleAvailability($itemId, $hotelId);
        setFlashMessage('success', 'Availability updated.');
    } catch (Exception $e) {
        setFlashMessage('error', 'Failed to update availability.');
    }
    redirect('/hotel/menu.php');
}

/**
 * Handle food image upload
 */
function handleImageUpload($file, $hotelId) {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowedExts  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $allowedTypes = ['image/jpeg', 'image/pjpeg', 'image/png', 'image/webp', 'image/gif'];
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

    $filename  = 'food_' . $hotelId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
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

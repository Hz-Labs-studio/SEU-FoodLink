<?php
/**
 * SEU FoodLink - Auth Controller
 * Handles hotel registration, login, and logout
 */

session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$hotelModel = new Hotel($pdo);
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'register':
        handleRegister($hotelModel);
        break;
    case 'login':
        handleLogin($hotelModel);
        break;
    case 'logout':
        handleLogout();
        break;
    default:
        redirect('/login.php');
}

function handleRegister($hotelModel) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/register-hotel.php');
        return;
    }

    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request. Please try again.');
        redirect('/register-hotel.php');
        return;
    }

    $data = [
        'hotel_name'       => trim($_POST['hotel_name'] ?? ''),
        'owner_name'       => trim($_POST['owner_name'] ?? ''),
        'email'            => trim($_POST['email'] ?? ''),
        'phone'            => trim($_POST['phone'] ?? ''),
        'address'          => trim($_POST['address'] ?? ''),
        'password'         => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
    ];

    // Validate
    $errors = validateHotelRegistration($data);

    // Check duplicate email
    if (empty($errors) && $hotelModel->emailExists($data['email'])) {
        $errors[] = "This email is already registered.";
    }

    if (!empty($errors)) {
        $_SESSION['reg_errors'] = $errors;
        $_SESSION['reg_data']   = $data;
        redirect('/register-hotel.php');
        return;
    }

    try {
        $hotelId = $hotelModel->register($data);
        setFlashMessage('success', 'Registration successful! Please log in.');
        redirect('/login.php');
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        setFlashMessage('error', 'Registration failed. Please try again.');
        redirect('/register-hotel.php');
    }
}

function handleLogin($hotelModel) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/login.php');
        return;
    }

    // Verify CSRF
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlashMessage('error', 'Invalid request. Please try again.');
        redirect('/login.php');
        return;
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        setFlashMessage('error', 'Please enter your email and password.');
        redirect('/login.php');
        return;
    }

    $hotel = $hotelModel->verifyLogin($email, $password);

    if ($hotel) {
        $_SESSION['hotel_id']   = $hotel['hotel_id'];
        $_SESSION['hotel_name'] = $hotel['hotel_name'];
        $_SESSION['hotel_email']= $hotel['email'];
        redirect('/hotel/dashboard.php');
    } else {
        setFlashMessage('error', 'Invalid email or password.');
        redirect('/login.php');
    }
}

function handleLogout() {
    session_destroy();
    redirect('/login.php');
}

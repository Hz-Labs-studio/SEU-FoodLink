<?php
/**
 * SEU FoodLink - Logout Handler
 */
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear hotel session data
unset($_SESSION['hotel_id']);
unset($_SESSION['hotel_name']);
unset($_SESSION['hotel_email']);

setFlashMessage('success', 'You have been logged out successfully.');
redirect('login.php');

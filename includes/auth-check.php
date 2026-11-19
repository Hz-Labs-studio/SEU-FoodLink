<?php
/**
 * SEU FoodLink - Authentication Check
 * 
 * Include this file at the top of any hotel management page
 * to ensure the user is authenticated.
 */

session_start();

if (!isset($_SESSION['hotel_id'])) {
    header("Location: /login.php");
    exit;
}

// Make hotel info available to all pages
$currentHotelId   = $_SESSION['hotel_id'];
$currentHotelName = $_SESSION['hotel_name'] ?? 'Hotel';

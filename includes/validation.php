<?php
/**
 * SEU FoodLink - Input Validation Functions
 */

/**
 * Validate required field
 */
function validateRequired($value, $fieldName) {
    $value = trim($value);
    if (empty($value)) {
        return "$fieldName is required.";
    }
    return null;
}

/**
 * Validate email format
 */
function validateEmail($email) {
    $email = trim($email);
    if (empty($email)) {
        return "Email is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address.";
    }
    return null;
}

/**
 * Validate phone number (Sri Lankan format)
 */
function validatePhone($phone) {
    $phone = trim($phone);
    if (empty($phone)) {
        return "Mobile number is required.";
    }
    // Sri Lankan phone: starts with 0, 10 digits total
    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        return "Please enter a valid 10-digit mobile number starting with 0.";
    }
    return null;
}

/**
 * Validate password strength
 */
function validatePassword($password) {
    if (empty($password)) {
        return "Password is required.";
    }
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters long.";
    }
    return null;
}

/**
 * Validate password confirmation
 */
function validatePasswordConfirm($password, $confirm) {
    if ($password !== $confirm) {
        return "Passwords do not match.";
    }
    return null;
}

/**
 * Validate price
 */
function validatePrice($price) {
    if (!is_numeric($price) || $price <= 0) {
        return "Price must be a positive number.";
    }
    return null;
}

/**
 * Validate quantity
 */
function validateQuantity($quantity) {
    if (!is_numeric($quantity) || intval($quantity) < 1) {
        return "Quantity must be at least 1.";
    }
    return null;
}

/**
 * Validate string length
 */
function validateLength($value, $fieldName, $min = 1, $max = 255) {
    $len = strlen(trim($value));
    if ($len < $min) {
        return "$fieldName must be at least $min characters.";
    }
    if ($len > $max) {
        return "$fieldName must not exceed $max characters.";
    }
    return null;
}

/**
 * Sanitize string input
 */
function sanitizeInput($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate hotel registration form
 */
function validateHotelRegistration($data) {
    $errors = [];

    $err = validateRequired($data['hotel_name'] ?? '', 'Hotel name');
    if ($err) $errors[] = $err;

    $err = validateRequired($data['owner_name'] ?? '', 'Owner name');
    if ($err) $errors[] = $err;

    $err = validateEmail($data['email'] ?? '');
    if ($err) $errors[] = $err;

    $err = validatePhone($data['phone'] ?? '');
    if ($err) $errors[] = $err;

    $err = validateRequired($data['address'] ?? '', 'Address');
    if ($err) $errors[] = $err;

    $err = validatePassword($data['password'] ?? '');
    if ($err) $errors[] = $err;

    $err = validatePasswordConfirm($data['password'] ?? '', $data['confirm_password'] ?? '');
    if ($err) $errors[] = $err;

    return $errors;
}

/**
 * Validate checkout form
 */
function validateCheckout($data) {
    $errors = [];

    $err = validateRequired($data['customer_name'] ?? '', 'Customer name');
    if ($err) $errors[] = $err;

    $err = validatePhone($data['customer_phone'] ?? '');
    if ($err) $errors[] = $err;

    $err = validateRequired($data['delivery_location'] ?? '', 'Delivery location');
    if ($err) $errors[] = $err;

    return $errors;
}

/**
 * Validate menu item form
 */
function validateMenuItem($data) {
    $errors = [];

    $err = validateRequired($data['item_name'] ?? '', 'Food name');
    if ($err) $errors[] = $err;

    $err = validateRequired($data['category_id'] ?? '', 'Category');
    if ($err) $errors[] = $err;

    $err = validatePrice($data['price'] ?? 0);
    if ($err) $errors[] = $err;

    $validMealPeriods = ['breakfast', 'lunch', 'dinner', 'all_day'];
    if (!in_array($data['meal_period'] ?? '', $validMealPeriods)) {
        $errors[] = "Please select a valid meal period.";
    }

    return $errors;
}

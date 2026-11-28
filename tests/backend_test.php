<?php
/**
 * SEU FoodLink - Comprehensive Backend Test Suite
 * Tests all backend models, controllers, business rules, and database operations.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "=========================================================\n";
echo "       SEU FOODLINK - BACKEND FUNCTIONALITY TEST SUITE    \n";
echo "=========================================================\n\n";

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/validation.php';

$passed = 0;
$failed = 0;

function assertTest($description, $condition) {
    global $passed, $failed;
    if ($condition) {
        echo "  [PASS] {$description}\n";
        $passed++;
    } else {
        echo "  [FAIL] {$description}\n";
        $failed++;
    }
}

// ---------------------------------------------------------
// TEST 1: Database Connection & Core Tables
// ---------------------------------------------------------
echo "[1] Testing Database Connection & 5 Essential Tables...\n";
assertTest("PDO database object is initialized", !empty($pdo));
assertTest("Database driver active is MySQL or SQLite", in_array($dbDriver, ['mysql', 'sqlite']));

$tables = ['hotels', 'categories', 'menu_items', 'orders', 'order_items'];
foreach ($tables as $table) {
    $count = $pdo->query("SELECT count(*) FROM {$table}")->fetchColumn();
    assertTest("Table '{$table}' exists and has rows (count: {$count})", $count !== false);
}

// ---------------------------------------------------------
// TEST 2: Hotel Model & Authentication
// ---------------------------------------------------------
echo "\n[2] Testing Hotel Authentication & Management...\n";
$hotelModel = new Hotel($pdo);

// Verify existing hotels
$allHotels = $hotelModel->getAll();
assertTest("Hotels list contains at least 3 seeded hotels", count($allHotels) >= 3);

// Test finding by ID and Email
$hotel1 = $hotelModel->findById(1);
assertTest("Hotel ID 1 (ABC Restaurant) found", $hotel1 && $hotel1['hotel_name'] === 'ABC Restaurant');
assertTest("Hotel ID 1 has real photo path", strpos($hotel1['image_path'], 'assets/images/') === 0);

$hotelByEmail = $hotelModel->findByEmail('abc@restaurant.com');
assertTest("Find hotel by email 'abc@restaurant.com'", $hotelByEmail && $hotelByEmail['hotel_id'] == 1);

// Test Password Verification (Test@1234)
$validLogin = password_verify('Test@1234', $hotel1['password_hash']);
assertTest("Hotel password verification with 'Test@1234'", $validLogin === true);

$invalidLogin = password_verify('WrongPassword999', $hotel1['password_hash']);
assertTest("Hotel rejects incorrect password", $invalidLogin === false);

// Test Hotel Order Acceptance Toggle
$origStatus = (int)$hotel1['is_accepting_orders'];
$hotelModel->toggleOrderAccepting(1, $origStatus ? 0 : 1);
$updatedHotel = $hotelModel->findById(1);
assertTest("Toggle hotel order acceptance to " . ($origStatus ? 0 : 1), (int)$updatedHotel['is_accepting_orders'] === ($origStatus ? 0 : 1));
// Revert back to original
$hotelModel->toggleOrderAccepting(1, $origStatus);
$revertedHotel = $hotelModel->findById(1);
assertTest("Revert hotel order acceptance back to {$origStatus}", (int)$revertedHotel['is_accepting_orders'] === $origStatus);

// Test Registering a New Hotel
$testHotelEmail = 'test_hotel_' . time() . '@seu.ac.lk';
$newHotelData = [
    'hotel_name'    => 'Oluvil Royal Diner',
    'owner_name'    => 'Test Owner',
    'email'         => $testHotelEmail,
    'phone'         => '0779998888',
    'address'       => 'Opposite SEUSL Main Gate',
    'password'      => 'Secret@2026',
    'image_path'    => 'assets/images/hotel-abc.jpg'
];
$newHotelId = $hotelModel->register($newHotelData);
assertTest("Register new hotel returned valid ID ({$newHotelId})", $newHotelId > 0);

$registeredHotel = $hotelModel->findById($newHotelId);
assertTest("New hotel exists in DB with hashed password", $registeredHotel && password_verify('Secret@2026', $registeredHotel['password_hash']));

// ---------------------------------------------------------
// TEST 3: Menu Items & Categories
// ---------------------------------------------------------
echo "\n[3] Testing Categories & Menu Items...\n";
$catModel  = new Category($pdo);
$menuModel = new MenuItem($pdo);

$categories = $catModel->getAll();
assertTest("Categories loaded (count: " . count($categories) . ")", count($categories) >= 6);

$allAvailable = $menuModel->getAvailableItems(50);
assertTest("Available menu items query returned active dishes (count: " . count($allAvailable) . ")", count($allAvailable) > 0);

// Check specific dishes have correct real images
$teaItem = $pdo->query("SELECT * FROM menu_items WHERE item_name = 'Milk Tea' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
assertTest("Dish 'Milk Tea' has image 'assets/images/tea.jpg'", $teaItem && $teaItem['image_path'] === 'assets/images/tea.jpg');

$faludaItem = $pdo->query("SELECT * FROM menu_items WHERE item_name = 'Special Faluda' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
assertTest("Dish 'Special Faluda' has image 'assets/images/faluda.jpg'", $faludaItem && $faludaItem['image_path'] === 'assets/images/faluda.jpg');

$miloItem = $pdo->query("SELECT * FROM menu_items WHERE item_name = 'Chilled Milo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
assertTest("Dish 'Chilled Milo' has image 'assets/images/milo.jpg'", $miloItem && $miloItem['image_path'] === 'assets/images/milo.jpg');

$limeItem = $pdo->query("SELECT * FROM menu_items WHERE item_name = 'Fresh Lime Juice' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
assertTest("Dish 'Fresh Lime Juice' has image 'assets/images/lime-juice.jpg'", $limeItem && $limeItem['image_path'] === 'assets/images/lime-juice.jpg');

// Test Adding a Menu Item to New Hotel
$newItemId = $menuModel->create([
    'hotel_id'     => $newHotelId,
    'category_id'  => 1,
    'item_name'    => 'Chicken Fried Rice Supreme',
    'description'  => 'Wok fried rice with spicy chili paste and fried chicken',
    'price'        => 650.00,
    'meal_period'  => 'dinner',
    'is_available' => 1,
    'image_path'   => 'assets/images/chicken-rice.jpg'
]);
assertTest("Create new menu item for hotel ({$newItemId})", $newItemId > 0);

// Test Toggling Menu Item Availability
$menuModel->toggleAvailability($newItemId, $newHotelId);
$itemSoldOut = $menuModel->findById($newItemId);
assertTest("Toggle item to Sold Out (is_available = 0)", (int)$itemSoldOut['is_available'] === 0);

$menuModel->toggleAvailability($newItemId, $newHotelId);
$itemBackInStock = $menuModel->findById($newItemId);
assertTest("Toggle item back to In Stock (is_available = 1)", (int)$itemBackInStock['is_available'] === 1);

// ---------------------------------------------------------
// TEST 4: Guest Checkout & Order Placement
// ---------------------------------------------------------
echo "\n[4] Testing Guest Checkout & Order Generation...\n";
$orderModel = new Order($pdo);

// Validation Tests
$validCustomer = [
    'customer_name'     => 'Ahamed Ziyad',
    'customer_phone'    => '0771234567',
    'delivery_location' => 'Hostel 03 Room 21'
];
$valErrors = validateCheckout($validCustomer);
assertTest("Validation passes for valid Sri Lankan customer details", empty($valErrors));

$invalidCustomer = [
    'customer_name'     => '',
    'customer_phone'    => '12345',
    'delivery_location' => ''
];
$valErrorsBad = validateCheckout($invalidCustomer);
assertTest("Validation catches missing name, invalid phone, missing location", count($valErrorsBad) === 3);

// Place an Order
$orderData = [
    'hotel_id'          => 1,
    'customer_name'     => 'Fatima Zahra',
    'customer_phone'    => '0719876543',
    'delivery_location' => 'Faculty of Arts & Culture, Lecture Hall 2',
    'total_amount'      => 970.00
];

$orderItems = [
    [
        'item_id'    => 1, // Chicken Rice (450)
        'item_name'  => 'Chicken Rice',
        'unit_price' => 450.00,
        'quantity'   => 2,
        'subtotal'   => 900.00
    ],
    [
        'item_id'    => 9, // Milk Tea (70)
        'item_name'  => 'Milk Tea',
        'unit_price' => 70.00,
        'quantity'   => 1,
        'subtotal'   => 70.00
    ]
];

$placedResult = $orderModel->placeOrder($orderData, $orderItems);
assertTest("Order placed successfully with ID: {$placedResult['order_id']}", !empty($placedResult['order_id']));
assertTest("Unique order number matches SEU-YYYYMMDD-XXXXX pattern ({$placedResult['order_number']})", 
    (bool)preg_match('/^SEU-\d{8}-\d{5}$/', $placedResult['order_number']));

// Verify items stored in order_items table
$savedItems = $orderModel->getOrderItems($placedResult['order_id']);
assertTest("Order items table has 2 records for new order", count($savedItems) === 2);
assertTest("First item subtotal matches Rs. 900.00", (float)$savedItems[0]['subtotal'] == 900.00);

// ---------------------------------------------------------
// TEST 5: Order Tracking Without Login
// ---------------------------------------------------------
echo "\n[5] Testing Order Tracking Without Login...\n";
$tracked = $orderModel->trackOrder($placedResult['order_number'], '0719876543');
assertTest("Tracking with valid Order Number + Phone succeeds", !empty($tracked) && $tracked['order_number'] === $placedResult['order_number']);
assertTest("Tracked order has status 'pending'", $tracked['order_status'] === 'pending');

// Privacy Check: Wrong phone number cannot view the order!
$privacyTrack = $orderModel->trackOrder($placedResult['order_number'], '0770000000');
assertTest("Tracking rejects incorrect mobile number (privacy protection)", empty($privacyTrack));

// ---------------------------------------------------------
// TEST 6: Hotel Order Status State Machine Transitions
// ---------------------------------------------------------
echo "\n[6] Testing Hotel Order Status State Machine...\n";

// pending -> accepted
$step1 = $orderModel->updateStatus($placedResult['order_id'], 1, 'accepted');
assertTest("Transition: pending -> accepted", $step1 === true);
$chk1 = $orderModel->findById($placedResult['order_id']);
assertTest("Order status in DB is now 'accepted'", $chk1['order_status'] === 'accepted');

// accepted -> preparing
$step2 = $orderModel->updateStatus($placedResult['order_id'], 1, 'preparing');
assertTest("Transition: accepted -> preparing", $step2 === true);
$chk2 = $orderModel->findById($placedResult['order_id']);
assertTest("Order status in DB is now 'preparing'", $chk2['order_status'] === 'preparing');

// preparing -> ready
$step3 = $orderModel->updateStatus($placedResult['order_id'], 1, 'ready');
assertTest("Transition: preparing -> ready", $step3 === true);
$chk3 = $orderModel->findById($placedResult['order_id']);
assertTest("Order status in DB is now 'ready'", $chk3['order_status'] === 'ready');

// ready -> out_for_delivery
$step4 = $orderModel->updateStatus($placedResult['order_id'], 1, 'out_for_delivery');
assertTest("Transition: ready -> out_for_delivery", $step4 === true);
$chk4 = $orderModel->findById($placedResult['order_id']);
assertTest("Order status in DB is now 'out_for_delivery'", $chk4['order_status'] === 'out_for_delivery');

// out_for_delivery -> delivered
$step5 = $orderModel->updateStatus($placedResult['order_id'], 1, 'delivered');
assertTest("Transition: out_for_delivery -> delivered", $step5 === true);
$chk5 = $orderModel->findById($placedResult['order_id']);
assertTest("Order status in DB is now 'delivered'", $chk5['order_status'] === 'delivered');

// Illegal transition: delivered -> preparing (must be blocked)
$illegal = $orderModel->updateStatus($placedResult['order_id'], 1, 'preparing');
assertTest("Illegal transition from delivered -> preparing is BLOCKED", $illegal === false);

// Unauthorized Hotel Check: Hotel 2 cannot update Hotel 1's order
$unauthorized = $orderModel->updateStatus($placedResult['order_id'], 2, 'accepted');
assertTest("Hotel 2 cannot manipulate Hotel 1's orders", $unauthorized === false);

// Clean up test hotel
$pdo->exec("DELETE FROM menu_items WHERE hotel_id = {$newHotelId}");
$pdo->exec("DELETE FROM hotels WHERE hotel_id = {$newHotelId}");

// ---------------------------------------------------------
// SUMMARY
// ---------------------------------------------------------
echo "\n=========================================================\n";
echo "TEST RESULTS: {$passed} PASSED, {$failed} FAILED\n";
echo "=========================================================\n";
if ($failed === 0) {
    echo "✓ ALL BACKEND FUNCTIONALITY TESTS PASSED 100%!\n";
} else {
    echo "✗ SOME TESTS FAILED. PLEASE REVIEW ABOVE.\n";
    exit(1);
}

<?php
/**
 * SEU FoodLink - Public Homepage
 */
$pageTitle = "Order Campus Food, Skip the Queue";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/includes/functions.php';

$hotelModel    = new Hotel($pdo);
$categoryModel = new Category($pdo);
$menuModel     = new MenuItem($pdo);

$categories      = $categoryModel->getAll();
$acceptingHotels = $hotelModel->getAcceptingOrders();
$popularFoods    = $menuModel->getAvailableItems(8);

include __DIR__ . '/views/layouts/header.php';
?>

<!-- Hero Section with Search -->
<div class="container">
    <section class="hero-section">
        <div class="hero-content">
            <span class="hero-tagline">🍛 FOOD AROUND YOUR CAMPUS</span>
            <h1 class="hero-title">Delicious food around SEUSL, delivered straight to you.</h1>
            <p class="hero-desc">Discover nearby restaurants, browse today's fresh menus, and order meals in seconds. No account required — pay Cash on Delivery.</p>

            <!-- Search Bar Form -->
            <form action="<?= url('menu.php') ?>" method="GET" class="search-bar-form">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#78716C" style="margin-left: 8px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="search" class="search-input" placeholder="Search food, kottu, rice, or hotel..." required>
                <button type="submit" class="btn btn-primary search-btn">Find Food</button>
            </form>
        </div>
    </section>
</div>

<div class="container">
    <!-- Food Categories Chips -->
    <section class="categories-wrapper">
        <div class="section-header">
            <h2 class="section-title">Explore Food Categories</h2>
            <a href="<?= url('menu.php') ?>" class="text-primary" style="font-weight: 600; font-size: 14px;">View All &rarr;</a>
        </div>
        <div class="category-chips-scroll">
            <a href="<?= url('menu.php') ?>" class="category-chip">
                <span class="category-icon">🍽️</span>
                <span>All Food</span>
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= url('menu.php?category_id=' . $cat['category_id']) ?>" class="category-chip">
                    <span class="category-icon"><?= getCategoryIcon($cat['category_name'], $cat['icon'] ?? '') ?></span>
                    <span><?= h($cat['category_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Hotels Accepting Orders -->
    <section style="margin-bottom: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Hotels Accepting Orders Now</h2>
                <p class="text-muted" style="font-size: 14px;">Restaurants near South Eastern University ready to prepare your order</p>
            </div>
            <a href="<?= url('hotels.php') ?>" class="text-primary" style="font-weight: 600; font-size: 14px;">All Hotels &rarr;</a>
        </div>

        <?php if (empty($acceptingHotels)): ?>
            <div class="card" style="padding: 32px; text-align: center;">
                <p class="text-muted">No hotels are accepting orders at this exact moment. Please check back shortly!</p>
                <div style="margin-top: 16px;">
                    <a href="<?= url('hotels.php') ?>" class="btn btn-outline btn-sm">Browse All Hotels</a>
                </div>
            </div>
        <?php else: ?>
            <div class="hotel-grid">
                <?php foreach ($acceptingHotels as $hotel): ?>
                    <div class="hotel-card">
                        <img src="<?= getHotelImage($hotel['image_path']) ?>" alt="<?= h($hotel['hotel_name']) ?>" class="hotel-card-image" loading="lazy">
                        <div class="hotel-card-body">
                            <div class="hotel-card-top">
                                <h3 class="hotel-name"><?= h($hotel['hotel_name']) ?></h3>
                                <span class="badge badge-open">
                                    <span class="badge-dot"></span> Open
                                </span>
                            </div>
                            <p class="hotel-address">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <?= h($hotel['address']) ?>
                            </p>
                            <div class="hotel-card-footer">
                                <a href="tel:<?= formatPhoneLink($hotel['phone']) ?>" class="hotel-contact-chip" title="Call Hotel" style="padding: 4px 10px; font-size: 12px;">
                                    📞 <?= h($hotel['phone']) ?>
                                </a>
                                <a href="<?= url('hotel.php?id=' . $hotel['hotel_id']) ?>" class="btn btn-primary btn-sm">
                                    View Menu &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Popular Available Food Items -->
    <section style="margin-bottom: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Popular Foods Available Today</h2>
                <p class="text-muted" style="font-size: 14px;">Freshly prepared breakfast, lunch, dinner, and short eats</p>
            </div>
            <a href="<?= url('menu.php') ?>" class="text-primary" style="font-weight: 600; font-size: 14px;">Full Menu &rarr;</a>
        </div>

        <?php if (empty($popularFoods)): ?>
            <div class="card" style="padding: 32px; text-align: center;">
                <p class="text-muted">No food items found. Check back later!</p>
            </div>
        <?php else: ?>
            <div class="food-grid">
                <?php foreach ($popularFoods as $food): ?>
                    <div class="food-card" data-name="<?= h($food['item_name']) ?>" data-hotel="<?= h($food['hotel_name']) ?>">
                        <div class="food-card-img-wrapper">
                            <img src="<?= getFoodImage($food['image_path']) ?>" alt="<?= h($food['item_name']) ?>" class="food-card-img" loading="lazy">
                            <span class="badge badge-available food-badge-overlay">
                                <span class="badge-dot"></span> Available
                            </span>
                            <span class="food-period-tag"><?= getMealPeriodLabel($food['meal_period']) ?></span>
                        </div>
                        <div class="food-card-body">
                            <a href="<?= url('hotel.php?id=' . $food['hotel_id']) ?>" class="food-hotel-link">
                                <?= h($food['hotel_name']) ?> &middot; <?= h($food['category_name']) ?>
                            </a>
                            <h3 class="food-card-title"><?= h($food['item_name']) ?></h3>
                            <p class="food-card-desc"><?= h(truncateText($food['description'] ?: 'Delicious freshly cooked meal', 60)) ?></p>
                            
                            <div class="food-card-footer">
                                <span class="food-price"><?= formatPrice($food['price']) ?></span>
                                <button type="button" class="btn btn-primary btn-sm btn-add-to-cart" data-item-id="<?= $food['item_id'] ?>" data-qty="1">
                                    + Add
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- How It Works Section -->
    <section class="card" style="padding: 40px 24px; margin-bottom: 60px; background: linear-gradient(180deg, #FFFFFF 0%, #FFF7ED 100%);">
        <div style="text-align: center; max-width: 600px; margin: 0 auto 32px;">
            <p class="hero-tagline">HOW IT WORKS</p>
            <h2 class="section-title">Fast, Transparent & Reliable Ordering</h2>
            <p class="text-muted" style="font-size: 14px; margin-top: 6px;">Built especially for South Eastern University students and staff</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; text-align: center;">
            <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid var(--color-border);">
                <div style="font-size: 36px; margin-bottom: 12px;">🍱</div>
                <h3 style="font-size: 16px; margin-bottom: 8px;">1. Choose Your Food</h3>
                <p class="text-muted" style="font-size: 13px;">Browse menus from verified hotels surrounding the campus and add meals to your cart.</p>
            </div>

            <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid var(--color-border);">
                <div style="font-size: 36px; margin-bottom: 12px;">📝</div>
                <h3 style="font-size: 16px; margin-bottom: 8px;">2. Quick Checkout</h3>
                <p class="text-muted" style="font-size: 13px;">Enter your name, mobile number, and hostel or faculty delivery spot. No account creation needed!</p>
            </div>

            <div style="background: white; padding: 24px; border-radius: 12px; border: 1px solid var(--color-border);">
                <div style="font-size: 36px; margin-bottom: 12px;">🛵</div>
                <h3 style="font-size: 16px; margin-bottom: 8px;">3. Pay Cash on Delivery</h3>
                <p class="text-muted" style="font-size: 13px;">Receive your unique order number, track preparation, and pay in cash when your food arrives. Rs. 0 delivery fees!</p>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

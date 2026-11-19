<?php
/**
 * SEU FoodLink - Hotel Menu Page
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/includes/functions.php';

$hotelModel    = new Hotel($pdo);
$menuModel     = new MenuItem($pdo);
$categoryModel = new Category($pdo);

$hotelId = intval($_GET['id'] ?? 0);
$hotel   = $hotelModel->findById($hotelId);

if (!$hotel) {
    setFlashMessage('error', 'Hotel not found.');
    redirect('hotels.php');
}

$pageTitle = $hotel['hotel_name'] . " - Daily Menu";

// Get hotel menu items
$menuItems = $menuModel->getByHotel($hotelId);

// Filter by meal period or category if requested
$selectedPeriod = $_GET['period'] ?? 'all';
$selectedCat    = intval($_GET['cat'] ?? 0);

$filteredItems = array_filter($menuItems, function($item) use ($selectedPeriod, $selectedCat) {
    if ($selectedPeriod !== 'all' && $item['meal_period'] !== 'all_day' && $item['meal_period'] !== $selectedPeriod) {
        return false;
    }
    if ($selectedCat > 0 && $item['category_id'] != $selectedCat) {
        return false;
    }
    return true;
});

// Categories available in this hotel
$hotelCats = $categoryModel->getCategoriesWithCounts($hotelId);

include __DIR__ . '/views/layouts/header.php';
?>

<!-- Hotel Banner Header -->
<section class="hotel-banner">
    <div class="container">
        <div class="hotel-banner-content">
            <div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 8px;">
                    <h1 style="font-size: 28px;"><?= h($hotel['hotel_name']) ?></h1>
                    <?php if ($hotel['is_accepting_orders']): ?>
                        <span class="badge badge-open">
                            <span class="badge-dot"></span> Currently Accepting Orders
                        </span>
                    <?php else: ?>
                        <span class="badge badge-closed">
                            <span class="badge-dot"></span> Currently Not Accepting Orders
                        </span>
                    <?php endif; ?>
                </div>

                <p class="text-muted" style="font-size: 14px; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    <?= h($hotel['address']) ?>
                </p>
                <p class="text-muted" style="font-size: 13px;">Owner / Manager: <?= h($hotel['owner_name']) ?></p>
            </div>

            <div>
                <a href="tel:<?= formatPhoneLink($hotel['phone']) ?>" class="btn btn-outline" style="border-radius: var(--radius-full);">
                    📞 Call Hotel: <?= h($hotel['phone']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Notice if hotel is closed -->
    <?php if (!$hotel['is_accepting_orders']): ?>
        <div class="alert alert-warning" style="margin-bottom: 24px;">
            <span class="alert-icon">⚠️</span>
            <span class="alert-text">
                <strong>Orders Currently Paused:</strong> <?= h($hotel['hotel_name']) ?> is not taking new orders at this moment. You may view their items, but checkout is blocked until they reopen.
            </span>
        </div>
    <?php endif; ?>

    <!-- Meal Period Filter Chips -->
    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 20px;">
        <span style="font-size: 13px; font-weight: 600; color: var(--color-text-secondary); margin-right: 4px;">Meal Period:</span>
        <a href="<?= url('hotel.php?id=' . $hotelId . '&period=all' . ($selectedCat ? '&cat=' . $selectedCat : '')) ?>" 
           class="btn btn-sm <?= $selectedPeriod === 'all' ? 'btn-primary' : 'btn-outline' ?>">All Meals</a>
        <a href="<?= url('hotel.php?id=' . $hotelId . '&period=breakfast' . ($selectedCat ? '&cat=' . $selectedCat : '')) ?>" 
           class="btn btn-sm <?= $selectedPeriod === 'breakfast' ? 'btn-primary' : 'btn-outline' ?>">Breakfast</a>
        <a href="<?= url('hotel.php?id=' . $hotelId . '&period=lunch' . ($selectedCat ? '&cat=' . $selectedCat : '')) ?>" 
           class="btn btn-sm <?= $selectedPeriod === 'lunch' ? 'btn-primary' : 'btn-outline' ?>">Lunch</a>
        <a href="<?= url('hotel.php?id=' . $hotelId . '&period=dinner' . ($selectedCat ? '&cat=' . $selectedCat : '')) ?>" 
           class="btn btn-sm <?= $selectedPeriod === 'dinner' ? 'btn-primary' : 'btn-outline' ?>">Dinner</a>
    </div>

    <!-- Live Search within this hotel's menu -->
    <div style="margin-bottom: 24px; max-width: 400px;">
        <input type="text" id="live-search-input" class="form-control" placeholder="Search in this hotel's menu...">
    </div>

    <!-- Menu Items Grid -->
    <?php if (empty($filteredItems)): ?>
        <div class="card" style="padding: 40px; text-align: center;">
            <p class="text-muted">No menu items match your selection in this hotel.</p>
            <div style="margin-top: 16px;">
                <a href="<?= url('hotel.php?id=' . $hotelId) ?>" class="btn btn-outline btn-sm">Clear Filter</a>
            </div>
        </div>
    <?php else: ?>
        <div class="food-grid">
            <?php foreach ($filteredItems as $item): ?>
                <div class="food-card <?= !$item['is_available'] ? 'sold-out' : '' ?>"
                     data-name="<?= h($item['item_name']) ?>"
                     data-desc="<?= h($item['description']) ?>"
                     data-hotel="<?= h($hotel['hotel_name']) ?>">
                    
                    <div class="food-card-img-wrapper">
                        <img src="<?= getFoodImage($item['image_path']) ?>" alt="<?= h($item['item_name']) ?>" class="food-card-img" loading="lazy">
                        
                        <?php if ($item['is_available']): ?>
                            <span class="badge badge-available food-badge-overlay">
                                <span class="badge-dot"></span> Available
                            </span>
                        <?php else: ?>
                            <span class="badge badge-sold-out food-badge-overlay">
                                <span class="badge-dot"></span> Sold Out
                            </span>
                        <?php endif; ?>

                        <span class="food-period-tag"><?= getMealPeriodLabel($item['meal_period']) ?></span>
                    </div>

                    <div class="food-card-body">
                        <span class="food-hotel-link"><?= h($item['category_name']) ?></span>
                        <h3 class="food-card-title"><?= h($item['item_name']) ?></h3>
                        <p class="food-card-desc"><?= h(truncateText($item['description'] ?: 'Freshly prepared for you', 70)) ?></p>

                        <div class="food-card-footer">
                            <span class="food-price"><?= formatPrice($item['price']) ?></span>

                            <?php if (!$hotel['is_accepting_orders']): ?>
                                <button type="button" class="btn btn-sm btn-outline" disabled title="Hotel is not accepting orders">
                                    Closed
                                </button>
                            <?php elseif (!$item['is_available']): ?>
                                <button type="button" class="btn btn-sm btn-outline" disabled title="Item is sold out">
                                    Sold Out
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary btn-sm btn-add-to-cart" data-item-id="<?= $item['item_id'] ?>" data-qty="1">
                                    + Add
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

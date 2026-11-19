<?php
/**
 * SEU FoodLink - Explore Food & Search Page
 */
$pageTitle = "Explore Campus Food & Menus";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/MenuItem.php';
require_once __DIR__ . '/models/Category.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/includes/functions.php';

$menuModel     = new MenuItem($pdo);
$categoryModel = new Category($pdo);
$hotelModel    = new Hotel($pdo);

// Extract filter parameters
$search       = trim($_GET['search'] ?? '');
$categoryId   = intval($_GET['category_id'] ?? 0);
$hotelId      = intval($_GET['hotel_id'] ?? 0);
$mealPeriod   = trim($_GET['meal_period'] ?? '');
$maxPrice     = !empty($_GET['max_price']) ? floatval($_GET['max_price']) : null;
$availableOnly= isset($_GET['available_only']) ? (bool)$_GET['available_only'] : false;
$sort         = trim($_GET['sort'] ?? 'name_asc');

$filters = [
    'search'         => $search,
    'category_id'    => $categoryId ?: null,
    'hotel_id'       => $hotelId ?: null,
    'meal_period'    => $mealPeriod ?: null,
    'max_price'      => $maxPrice,
    'available_only' => $availableOnly,
    'sort'           => $sort,
];

$items      = $menuModel->search($filters);
$categories = $categoryModel->getAll();
$hotels     = $hotelModel->getAll();

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px;">
    <!-- Page Header -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 26px;">Explore Campus Food & Menus</h1>
        <p class="text-muted" style="font-size: 14px;">Find what you're craving from restaurants surrounding SEUSL</p>
    </div>

    <!-- Filter & Search Controls Card -->
    <div class="card" style="padding: 20px; margin-bottom: 32px;">
        <form action="<?= url('menu.php') ?>" method="GET">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; align-items: flex-end;">
                
                <!-- Keyword Search -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Search Food</label>
                    <input type="text" name="search" class="form-control" placeholder="e.g. Chicken Rice, Kottu..." value="<?= h($search) ?>">
                </div>

                <!-- Category Filter -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Food Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= $categoryId == $cat['category_id'] ? 'selected' : '' ?>>
                                <?= h($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Hotel Filter -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Hotel / Restaurant</label>
                    <select name="hotel_id" class="form-control">
                        <option value="">All Hotels</option>
                        <?php foreach ($hotels as $h): ?>
                            <option value="<?= $h['hotel_id'] ?>" <?= $hotelId == $h['hotel_id'] ? 'selected' : '' ?>>
                                <?= h($h['hotel_name']) ?> <?= !$h['is_accepting_orders'] ? '(Closed)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Meal Period -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Meal Period</label>
                    <select name="meal_period" class="form-control">
                        <option value="">Any Time</option>
                        <option value="breakfast" <?= $mealPeriod === 'breakfast' ? 'selected' : '' ?>>Breakfast</option>
                        <option value="lunch" <?= $mealPeriod === 'lunch' ? 'selected' : '' ?>>Lunch</option>
                        <option value="dinner" <?= $mealPeriod === 'dinner' ? 'selected' : '' ?>>Dinner</option>
                    </select>
                </div>

                <!-- Max Price -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Max Price (Rs.)</label>
                    <input type="number" name="max_price" class="form-control" placeholder="e.g. 500" value="<?= $maxPrice ? h($maxPrice) : '' ?>" min="10" step="10">
                </div>

                <!-- Sort Order -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Sort By</label>
                    <select name="sort" class="form-control">
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name (A - Z)</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price (Low to High)</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price (High to Low)</option>
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    </select>
                </div>

                <!-- Submit / Clear Actions -->
                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">Filter</button>
                    <a href="<?= url('menu.php') ?>" class="btn btn-outline" title="Reset Filters">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
        <p class="text-muted" style="font-size: 14px;">
            Showing <strong><?= count($items) ?></strong> food items
        </p>
    </div>

    <!-- Items Grid -->
    <?php if (empty($items)): ?>
        <div class="card" style="padding: 48px; text-align: center;">
            <div style="font-size: 40px; margin-bottom: 12px;">🔍</div>
            <h3 style="font-size: 18px; margin-bottom: 8px;">No Food Items Found</h3>
            <p class="text-muted" style="font-size: 14px; max-width: 400px; margin: 0 auto 20px;">
                We couldn't find any meals matching your current filters. Try relaxing your price limit or clearing filters.
            </p>
            <a href="<?= url('menu.php') ?>" class="btn btn-primary btn-sm">Clear All Filters</a>
        </div>
    <?php else: ?>
        <div class="food-grid">
            <?php foreach ($items as $food): ?>
                <div class="food-card <?= !$food['is_available'] ? 'sold-out' : '' ?>"
                     data-name="<?= h($food['item_name']) ?>"
                     data-desc="<?= h($food['description']) ?>"
                     data-hotel="<?= h($food['hotel_name']) ?>">
                    
                    <div class="food-card-img-wrapper">
                        <img src="<?= getFoodImage($food['image_path']) ?>" alt="<?= h($food['item_name']) ?>" class="food-card-img" loading="lazy">
                        
                        <?php if ($food['is_available']): ?>
                            <span class="badge badge-available food-badge-overlay">
                                <span class="badge-dot"></span> Available
                            </span>
                        <?php else: ?>
                            <span class="badge badge-sold-out food-badge-overlay">
                                <span class="badge-dot"></span> Sold Out
                            </span>
                        <?php endif; ?>

                        <span class="food-period-tag"><?= getMealPeriodLabel($food['meal_period']) ?></span>
                    </div>

                    <div class="food-card-body">
                        <a href="<?= url('hotel.php?id=' . $food['hotel_id']) ?>" class="food-hotel-link" title="View hotel menu">
                            <?= h($food['hotel_name']) ?> &middot; <?= h($food['category_name']) ?>
                        </a>
                        <h3 class="food-card-title"><?= h($food['item_name']) ?></h3>
                        <p class="food-card-desc"><?= h(truncateText($food['description'] ?: 'Fresh campus meal', 60)) ?></p>

                        <div class="food-card-footer">
                            <span class="food-price"><?= formatPrice($food['price']) ?></span>

                            <?php if (!$food['is_accepting_orders']): ?>
                                <button type="button" class="btn btn-sm btn-outline" disabled title="Hotel is closed">
                                    Hotel Closed
                                </button>
                            <?php elseif (!$food['is_available']): ?>
                                <button type="button" class="btn btn-sm btn-outline" disabled title="Item is sold out">
                                    Sold Out
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary btn-sm btn-add-to-cart" data-item-id="<?= $food['item_id'] ?>" data-qty="1">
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

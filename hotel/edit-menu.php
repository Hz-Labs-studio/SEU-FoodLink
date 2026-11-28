<?php
/**
 * SEU FoodLink - Edit Menu Item Form
 */
$pageTitle = "Edit Menu Item";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/functions.php';

$menuModel     = new MenuItem($pdo);
$categoryModel = new Category($pdo);

$itemId = intval($_GET['id'] ?? 0);
$item   = $menuModel->findByIdAndHotel($itemId, $currentHotelId);

if (!$item) {
    setFlashMessage('error', 'Menu item not found or you do not have permission to edit it.');
    redirect('hotel/menu.php');
}

$categories = $categoryModel->getAll();

$menuErrors = $_SESSION['menu_errors'] ?? [];
unset($_SESSION['menu_errors']);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="<?= url('hotel/menu.php') ?>" class="text-muted" style="font-size: 13px;">&larr; Back to Menu List</a>
        <h1 style="font-size: 24px; margin-top: 8px;">Edit Menu Item</h1>
        <p class="text-muted" style="font-size: 14px;">Updating: <strong><?= h($item['item_name']) ?></strong></p>
    </div>

    <?php if (!empty($menuErrors)): ?>
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <span class="alert-icon">⚠️</span>
            <div class="alert-text">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($menuErrors as $err): ?>
                        <li><?= h($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <div class="card" style="padding: 28px;">
        <form action="<?= url('controllers/MenuController.php') ?>" method="POST" enctype="multipart/form-data" data-validate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">

            <!-- Item Name -->
            <div class="form-group">
                <label class="form-label" for="item_name">Food / Dish Name <span class="required">*</span></label>
                <input type="text" id="item_name" name="item_name" class="form-control" value="<?= h($item['item_name']) ?>" required autofocus>
            </div>

            <!-- Category & Meal Period -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="category_id">Food Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= $item['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
                                <?= h($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="meal_period">Meal Period <span class="required">*</span></label>
                    <select id="meal_period" name="meal_period" class="form-control" required>
                        <option value="all_day" <?= $item['meal_period'] === 'all_day' ? 'selected' : '' ?>>All Day</option>
                        <option value="breakfast" <?= $item['meal_period'] === 'breakfast' ? 'selected' : '' ?>>Breakfast</option>
                        <option value="lunch" <?= $item['meal_period'] === 'lunch' ? 'selected' : '' ?>>Lunch</option>
                        <option value="dinner" <?= $item['meal_period'] === 'dinner' ? 'selected' : '' ?>>Dinner</option>
                    </select>
                </div>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label class="form-label" for="price">Price in LKR (Rs.) <span class="required">*</span></label>
                <input type="number" id="price" name="price" class="form-control" value="<?= h($item['price']) ?>" step="10" min="10" required>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label class="form-label" for="description">Description (Optional)</label>
                <textarea id="description" name="description" class="form-control"><?= h($item['description']) ?></textarea>
            </div>

            <!-- Current Image & Replacement -->
            <div class="form-group">
                <label class="form-label" for="food_image">Food Photo</label>
                <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
                    <img id="current-food-img" src="<?= getFoodImage($item['image_path']) ?>" alt="Current image" style="width: 72px; height: 72px; border-radius: var(--radius-md); object-fit: cover; border: 2px solid var(--color-border); box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <div>
                        <span class="text-muted" style="font-size: 13px; display: block;" id="food-img-label">Current food image</span>
                        <span style="font-size: 11px; color: var(--color-primary);" id="food-img-status">Select a new file below to replace</span>
                    </div>
                </div>
                <input type="file" id="food_image" name="food_image" class="form-control" accept="image/jpeg,image/png,image/webp" onchange="previewEditFoodImage(this)">
                <span class="form-hint">Upload a new image only if you wish to replace the current one (Max 5MB).</span>
            </div>

            <script>
            function previewEditFoodImage(input) {
                const img = document.getElementById('current-food-img');
                const label = document.getElementById('food-img-label');
                const status = document.getElementById('food-img-status');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                        img.style.borderColor = 'var(--color-primary)';
                        label.textContent = 'New Image Selected:';
                        status.textContent = input.files[0].name;
                        status.style.color = 'var(--color-success)';
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
            </script>

            <!-- Availability Checkbox -->
            <div style="margin: 20px 0; display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" id="is_available" name="is_available" value="1" <?= $item['is_available'] ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--color-primary);">
                <label for="is_available" style="font-weight: 600; font-size: 14px; cursor: pointer;">
                    Available for ordering (uncheck to mark Sold Out)
                </label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Update Menu Item
                </button>
                <a href="<?= url('hotel/menu.php') ?>" class="btn btn-outline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

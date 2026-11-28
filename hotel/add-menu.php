<?php
/**
 * SEU FoodLink - Add New Menu Item Form
 */
$pageTitle = "Add New Food Item";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../includes/functions.php';

$categoryModel = new Category($pdo);
$categories    = $categoryModel->getAll();

$menuErrors = $_SESSION['menu_errors'] ?? [];
$menuData   = $_SESSION['menu_data'] ?? [];
unset($_SESSION['menu_errors'], $_SESSION['menu_data']);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="max-width: 680px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="<?= url('hotel/menu.php') ?>" class="text-muted" style="font-size: 13px;">&larr; Back to Menu List</a>
        <h1 style="font-size: 24px; margin-top: 8px;">Add New Menu Item</h1>
        <p class="text-muted" style="font-size: 14px;">Create a new dish for students to order</p>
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
            <input type="hidden" name="action" value="add">

            <!-- Item Name -->
            <div class="form-group">
                <label class="form-label" for="item_name">Food / Dish Name <span class="required">*</span></label>
                <input type="text" id="item_name" name="item_name" class="form-control" placeholder="e.g. Chicken Fried Rice" value="<?= h($menuData['item_name'] ?? '') ?>" required autofocus>
            </div>

            <!-- Category & Meal Period -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label class="form-label" for="category_id">Food Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= ($menuData['category_id'] ?? '') == $cat['category_id'] ? 'selected' : '' ?>>
                                <?= h($cat['category_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="meal_period">Meal Period <span class="required">*</span></label>
                    <select id="meal_period" name="meal_period" class="form-control" required>
                        <option value="all_day" <?= ($menuData['meal_period'] ?? 'all_day') === 'all_day' ? 'selected' : '' ?>>All Day</option>
                        <option value="breakfast" <?= ($menuData['meal_period'] ?? '') === 'breakfast' ? 'selected' : '' ?>>Breakfast</option>
                        <option value="lunch" <?= ($menuData['meal_period'] ?? '') === 'lunch' ? 'selected' : '' ?>>Lunch</option>
                        <option value="dinner" <?= ($menuData['meal_period'] ?? '') === 'dinner' ? 'selected' : '' ?>>Dinner</option>
                    </select>
                </div>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label class="form-label" for="price">Price in LKR (Rs.) <span class="required">*</span></label>
                <input type="number" id="price" name="price" class="form-control" placeholder="e.g. 450.00" value="<?= h($menuData['price'] ?? '') ?>" step="10" min="10" required>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label class="form-label" for="description">Description (Optional)</label>
                <textarea id="description" name="description" class="form-control" placeholder="Ingredients, portion size, spiciness level..."><?= h($menuData['description'] ?? '') ?></textarea>
            </div>

            <!-- Food Image -->
            <div class="form-group">
                <label class="form-label" for="food_image">Food Photo (Optional)</label>
                <div id="image-preview-wrapper" style="display: none; margin-bottom: 10px;">
                    <img id="image-preview" src="#" alt="Food Preview" style="width: 120px; height: 120px; object-fit: cover; border-radius: var(--radius-md); border: 2px solid var(--color-primary); box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                </div>
                <input type="file" id="food_image" name="food_image" class="form-control" accept="image/jpeg,image/png,image/webp" onchange="previewFoodImage(this)">
                <span class="form-hint">Accepted formats: JPG, PNG, WEBP (Max 5MB). Authentic photo is used if omitted.</span>
            </div>

            <script>
            function previewFoodImage(input) {
                const previewWrapper = document.getElementById('image-preview-wrapper');
                const previewImg = document.getElementById('image-preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewWrapper.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                } else {
                    previewWrapper.style.display = 'none';
                }
            }
            </script>

            <!-- Availability Checkbox -->
            <div style="margin: 20px 0; display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" id="is_available" name="is_available" value="1" <?= (!isset($menuData['is_available']) || $menuData['is_available']) ? 'checked' : '' ?> style="width: 18px; height: 18px; accent-color: var(--color-primary);">
                <label for="is_available" style="font-weight: 600; font-size: 14px; cursor: pointer;">
                    Available for ordering immediately
                </label>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Save Menu Item
                </button>
                <a href="<?= url('hotel/menu.php') ?>" class="btn btn-outline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

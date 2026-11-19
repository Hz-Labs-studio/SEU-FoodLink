<?php
/**
 * SEU FoodLink - Hotel Menu Management Page
 */
$pageTitle = "Menu Management";
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/MenuItem.php';
require_once __DIR__ . '/../includes/functions.php';

$menuModel = new MenuItem($pdo);
$menuItems = $menuModel->getByHotel($currentHotelId);

include __DIR__ . '/../views/layouts/hotel-header.php';
?>

<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 24px;">Menu Management</h1>
        <p class="text-muted" style="font-size: 14px;">Manage your restaurant's food items, prices, and availability</p>
    </div>
    <a href="<?= url('hotel/add-menu.php') ?>" class="btn btn-primary">
        + Add New Food Item
    </a>
</div>

<div class="card">
    <?php if (empty($menuItems)): ?>
        <div style="padding: 60px 24px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 16px;">🍲</div>
            <h2 style="font-size: 18px; margin-bottom: 8px;">No menu items added yet</h2>
            <p class="text-muted" style="font-size: 14px; max-width: 400px; margin: 0 auto 20px;">
                Start building your menu so students at SEUSL can discover and order your dishes.
            </p>
            <a href="<?= url('hotel/add-menu.php') ?>" class="btn btn-primary">
                + Add Your First Dish
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Dish</th>
                        <th>Category</th>
                        <th>Meal Period</th>
                        <th>Price</th>
                        <th>Availability</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menuItems as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?= getFoodImage($item['image_path']) ?>" alt="<?= h($item['item_name']) ?>" class="menu-item-row-img">
                                    <div>
                                        <strong style="font-size: 15px; display: block;"><?= h($item['item_name']) ?></strong>
                                        <span class="text-muted" style="font-size: 12px;">
                                            <?= h(truncateText($item['description'] ?: 'No description provided', 50)) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td><?= h($item['category_name']) ?></td>
                            <td>
                                <span class="badge" style="background: var(--color-surface-muted); color: var(--color-text);">
                                    <?= getMealPeriodLabel($item['meal_period']) ?>
                                </span>
                            </td>
                            <td><strong style="color: var(--color-primary);"><?= formatPrice($item['price']) ?></strong></td>
                            <td>
                                <!-- Inline One-Click Availability Toggle -->
                                <form action="<?= url('controllers/MenuController.php') ?>" method="POST" style="display: inline;">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="toggle-availability">
                                    <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                    <?php if ($item['is_available']): ?>
                                        <button type="submit" class="badge badge-available" style="border: none; cursor: pointer;" title="Click to mark Sold Out">
                                            <span class="badge-dot"></span> Available (Toggle)
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="badge badge-sold-out" style="border: none; cursor: pointer;" title="Click to mark Available">
                                            <span class="badge-dot"></span> Sold Out (Toggle)
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="<?= url('hotel/edit-menu.php?id=' . $item['item_id']) ?>" class="btn btn-sm btn-outline">
                                        Edit
                                    </a>
                                    <form action="<?= url('controllers/MenuController.php') ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item?');" style="display: inline;">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="item_id" value="<?= $item['item_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline" style="color: var(--color-danger); border-color: #FECACA;">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../views/layouts/hotel-footer.php'; ?>

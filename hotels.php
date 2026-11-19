<?php
/**
 * SEU FoodLink - Hotels Directory
 */
$pageTitle = "Explore Hotels Near SEUSL";
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Hotel.php';
require_once __DIR__ . '/includes/functions.php';

$hotelModel = new Hotel($pdo);

$filter = $_GET['filter'] ?? 'all';
if ($filter === 'open') {
    $hotels = $hotelModel->getAcceptingOrders();
} else {
    $hotels = $hotelModel->getAll();
}

include __DIR__ . '/views/layouts/header.php';
?>

<div class="container" style="padding-top: 24px;">
    <!-- Breadcrumb / Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div>
            <h1 style="font-size: 26px;">Hotels & Restaurants Near Campus</h1>
            <p class="text-muted" style="font-size: 14px;">Select a restaurant to view their full daily menu</p>
        </div>

        <!-- Filter Pills -->
        <div style="display: flex; gap: 8px;">
            <a href="<?= url('hotels.php?filter=all') ?>" class="btn btn-sm <?= $filter === 'all' ? 'btn-primary' : 'btn-outline' ?>">
                All Hotels (<?= count($hotelModel->getAll()) ?>)
            </a>
            <a href="<?= url('hotels.php?filter=open') ?>" class="btn btn-sm <?= $filter === 'open' ? 'btn-primary' : 'btn-outline' ?>">
                Accepting Orders (<?= count($hotelModel->getAcceptingOrders()) ?>)
            </a>
        </div>
    </div>

    <?php if (empty($hotels)): ?>
        <div class="card" style="padding: 40px; text-align: center;">
            <p class="text-muted">No hotels match this filter.</p>
            <div style="margin-top: 16px;">
                <a href="<?= url('hotels.php?filter=all') ?>" class="btn btn-outline btn-sm">Show All Hotels</a>
            </div>
        </div>
    <?php else: ?>
        <div class="hotel-grid">
            <?php foreach ($hotels as $hotel): ?>
                <div class="hotel-card">
                    <img src="<?= getHotelImage($hotel['image_path']) ?>" alt="<?= h($hotel['hotel_name']) ?>" class="hotel-card-image" loading="lazy">
                    <div class="hotel-card-body">
                        <div class="hotel-card-top">
                            <h2 class="hotel-name"><?= h($hotel['hotel_name']) ?></h2>
                            <?php if ($hotel['is_accepting_orders']): ?>
                                <span class="badge badge-open">
                                    <span class="badge-dot"></span> Open
                                </span>
                            <?php else: ?>
                                <span class="badge badge-closed">
                                    <span class="badge-dot"></span> Closed
                                </span>
                            <?php endif; ?>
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
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>

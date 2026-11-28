<?php
/**
 * SEU FoodLink - MenuItem Model
 */

class MenuItem {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Create a new menu item
     */
    public function create($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO menu_items (hotel_id, category_id, item_name, description, price,
             meal_period, available_from, available_until, is_available, image_path)
             VALUES (:hotel_id, :category_id, :item_name, :description, :price,
             :meal_period, :available_from, :available_until, :is_available, :image_path)"
        );
        $stmt->execute([
            'hotel_id'        => $data['hotel_id'],
            'category_id'     => $data['category_id'],
            'item_name'       => $data['item_name'],
            'description'     => $data['description'] ?? '',
            'price'           => $data['price'],
            'meal_period'     => $data['meal_period'],
            'available_from'  => !empty($data['available_from']) ? $data['available_from'] : null,
            'available_until' => !empty($data['available_until']) ? $data['available_until'] : null,
            'is_available'    => $data['is_available'] ?? 1,
            'image_path'      => $data['image_path'] ?? null,
        ]);
        return $this->pdo->lastInsertId();
    }

    /**
     * Update a menu item
     */
    public function update($itemId, $hotelId, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE menu_items SET category_id = :category_id, item_name = :item_name,
             description = :description, price = :price, meal_period = :meal_period,
             available_from = :available_from, available_until = :available_until,
             is_available = :is_available, image_path = COALESCE(:image_path, image_path)
             WHERE item_id = :item_id AND hotel_id = :hotel_id"
        );
        return $stmt->execute([
            'category_id'     => $data['category_id'],
            'item_name'       => $data['item_name'],
            'description'     => $data['description'] ?? '',
            'price'           => $data['price'],
            'meal_period'     => $data['meal_period'],
            'available_from'  => !empty($data['available_from']) ? $data['available_from'] : null,
            'available_until' => !empty($data['available_until']) ? $data['available_until'] : null,
            'is_available'    => $data['is_available'] ?? 1,
            'image_path'      => $data['image_path'] ?? null,
            'item_id'         => $itemId,
            'hotel_id'        => $hotelId,
        ]);
    }

    /**
     * Delete a menu item (only if not in any order)
     */
    public function delete($itemId, $hotelId) {
        // Check if item has been ordered
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM order_items WHERE item_id = :item_id"
        );
        $stmt->execute(['item_id' => $itemId]);
        $orderCount = $stmt->fetchColumn();

        if ($orderCount > 0) {
            // Mark as unavailable instead of deleting
            $stmt = $this->pdo->prepare(
                "UPDATE menu_items SET is_available = 0 WHERE item_id = :item_id AND hotel_id = :hotel_id"
            );
            return $stmt->execute(['item_id' => $itemId, 'hotel_id' => $hotelId]);
        }

        $stmt = $this->pdo->prepare(
            "DELETE FROM menu_items WHERE item_id = :item_id AND hotel_id = :hotel_id"
        );
        return $stmt->execute(['item_id' => $itemId, 'hotel_id' => $hotelId]);
    }

    /**
     * Find menu item by ID
     */
    public function findById($itemId) {
        $stmt = $this->pdo->prepare(
            "SELECT m.*, c.category_name, h.hotel_name, h.is_accepting_orders
             FROM menu_items m
             JOIN categories c ON m.category_id = c.category_id
             JOIN hotels h ON m.hotel_id = h.hotel_id
             WHERE m.item_id = :item_id"
        );
        $stmt->execute(['item_id' => $itemId]);
        return $stmt->fetch();
    }

    /**
     * Find menu item by ID and hotel (ownership check)
     */
    public function findByIdAndHotel($itemId, $hotelId) {
        $stmt = $this->pdo->prepare(
            "SELECT m.*, c.category_name
             FROM menu_items m
             JOIN categories c ON m.category_id = c.category_id
             WHERE m.item_id = :item_id AND m.hotel_id = :hotel_id"
        );
        $stmt->execute(['item_id' => $itemId, 'hotel_id' => $hotelId]);
        return $stmt->fetch();
    }

    /**
     * Get all menu items for a hotel
     */
    public function getByHotel($hotelId) {
        $stmt = $this->pdo->prepare(
            "SELECT m.*, c.category_name
             FROM menu_items m
             JOIN categories c ON m.category_id = c.category_id
             WHERE m.hotel_id = :hotel_id
             ORDER BY m.meal_period, c.category_name, m.item_name"
        );
        $stmt->execute(['hotel_id' => $hotelId]);
        return $stmt->fetchAll();
    }

    /**
     * Toggle availability
     */
    public function toggleAvailability($itemId, $hotelId) {
        $stmt = $this->pdo->prepare(
            "UPDATE menu_items SET is_available = NOT is_available
             WHERE item_id = :item_id AND hotel_id = :hotel_id"
        );
        return $stmt->execute(['item_id' => $itemId, 'hotel_id' => $hotelId]);
    }

    /**
     * Search and filter menu items (public browsing)
     */
    public function search($filters = []) {
        $sql = "SELECT m.*, c.category_name, h.hotel_name, h.hotel_id, h.is_accepting_orders, h.phone as hotel_phone
                FROM menu_items m
                JOIN categories c ON m.category_id = c.category_id
                JOIN hotels h ON m.hotel_id = h.hotel_id
                WHERE 1=1";
        $params = [];

        // Search by food name
        if (!empty($filters['search'])) {
            $sql .= " AND (m.item_name LIKE :search OR m.description LIKE :search2)";
            $params['search']  = '%' . $filters['search'] . '%';
            $params['search2'] = '%' . $filters['search'] . '%';
        }

        // Filter by category
        if (!empty($filters['category_id'])) {
            $sql .= " AND m.category_id = :category_id";
            $params['category_id'] = $filters['category_id'];
        }

        // Filter by hotel
        if (!empty($filters['hotel_id'])) {
            $sql .= " AND m.hotel_id = :hotel_id";
            $params['hotel_id'] = $filters['hotel_id'];
        }

        // Filter by meal period
        if (!empty($filters['meal_period'])) {
            $sql .= " AND (m.meal_period = :meal_period OR m.meal_period = 'all_day')";
            $params['meal_period'] = $filters['meal_period'];
        }

        // Filter by availability
        if (isset($filters['available_only']) && $filters['available_only']) {
            $sql .= " AND m.is_available = 1";
        }

        // Filter by max price
        if (!empty($filters['max_price'])) {
            $sql .= " AND m.price <= :max_price";
            $params['max_price'] = $filters['max_price'];
        }

        // Filter by min price
        if (!empty($filters['min_price'])) {
            $sql .= " AND m.price >= :min_price";
            $params['min_price'] = $filters['min_price'];
        }

        // Sort
        $sortOptions = [
            'price_asc'  => 'm.price ASC',
            'price_desc' => 'm.price DESC',
            'name_asc'   => 'm.item_name ASC',
            'newest'     => 'm.created_at DESC',
        ];
        $sort = $sortOptions[$filters['sort'] ?? ''] ?? 'm.item_name ASC';
        $sql .= " ORDER BY m.is_available DESC, " . $sort;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get popular/available items for homepage
     */
    public function getAvailableItems($limit = 8) {
        $stmt = $this->pdo->prepare(
            "SELECT m.*, c.category_name, h.hotel_name, h.is_accepting_orders
             FROM menu_items m
             JOIN categories c ON m.category_id = c.category_id
             JOIN hotels h ON m.hotel_id = h.hotel_id
             WHERE m.is_available = 1 AND h.is_accepting_orders = 1
             ORDER BY m.created_at DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

<?php
/**
 * SEU FoodLink - Category Model
 */

class Category {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Get all categories
     */
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY category_name");
        return $stmt->fetchAll();
    }

    /**
     * Get category by ID
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE category_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Get categories with item counts for a hotel
     */
    public function getCategoriesWithCounts($hotelId = null) {
        $sql = "SELECT c.*, COUNT(m.item_id) as item_count
                FROM categories c
                LEFT JOIN menu_items m ON c.category_id = m.category_id AND m.is_available = 1";
        
        if ($hotelId) {
            $sql .= " AND m.hotel_id = :hotel_id";
        }
        
        $sql .= " GROUP BY c.category_id ORDER BY c.category_name";
        
        $stmt = $this->pdo->prepare($sql);
        if ($hotelId) {
            $stmt->execute(['hotel_id' => $hotelId]);
        } else {
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }
}

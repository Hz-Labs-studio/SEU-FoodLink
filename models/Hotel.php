<?php
/**
 * SEU FoodLink - Hotel Model
 * Database operations for hotels table
 */

class Hotel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Register a new hotel
     */
    public function register($data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO hotels (hotel_name, owner_name, email, phone, address, password_hash)
             VALUES (:hotel_name, :owner_name, :email, :phone, :address, :password_hash)"
        );
        $stmt->execute([
            'hotel_name'    => $data['hotel_name'],
            'owner_name'    => $data['owner_name'],
            'email'         => $data['email'],
            'phone'         => $data['phone'],
            'address'       => $data['address'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
        return $this->pdo->lastInsertId();
    }

    /**
     * Find hotel by email
     */
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Find hotel by ID
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE hotel_id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Get all hotels
     */
    public function getAll() {
        $stmt = $this->pdo->query(
            "SELECT h.*, COUNT(m.item_id) as menu_count
             FROM hotels h
             LEFT JOIN menu_items m ON h.hotel_id = m.hotel_id AND m.is_available = 1
             GROUP BY h.hotel_id
             ORDER BY h.is_accepting_orders DESC, h.hotel_name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Get hotels that are accepting orders
     */
    public function getAcceptingOrders() {
        $stmt = $this->pdo->query(
            "SELECT h.*, COUNT(m.item_id) as menu_count
             FROM hotels h
             LEFT JOIN menu_items m ON h.hotel_id = m.hotel_id AND m.is_available = 1
             GROUP BY h.hotel_id
             HAVING h.is_accepting_orders = 1
             ORDER BY h.hotel_name ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Update hotel profile
     */
    public function updateProfile($hotelId, $data) {
        $stmt = $this->pdo->prepare(
            "UPDATE hotels SET hotel_name = :hotel_name, owner_name = :owner_name,
             phone = :phone, address = :address, image_path = COALESCE(:image_path, image_path)
             WHERE hotel_id = :hotel_id"
        );
        return $stmt->execute([
            'hotel_name' => $data['hotel_name'],
            'owner_name' => $data['owner_name'],
            'phone'      => $data['phone'],
            'address'    => $data['address'],
            'image_path' => $data['image_path'] ?? null,
            'hotel_id'   => $hotelId,
        ]);
    }

    /**
     * Toggle order accepting status
     */
    public function toggleOrderAccepting($hotelId, $status) {
        $stmt = $this->pdo->prepare(
            "UPDATE hotels SET is_accepting_orders = :status WHERE hotel_id = :hotel_id"
        );
        return $stmt->execute([
            'status'   => $status ? 1 : 0,
            'hotel_id' => $hotelId,
        ]);
    }

    /**
     * Check if email is already registered
     */
    public function emailExists($email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM hotels WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Verify login credentials
     */
    public function verifyLogin($email, $password) {
        $hotel = $this->findByEmail($email);
        if ($hotel && password_verify($password, $hotel['password_hash'])) {
            return $hotel;
        }
        return false;
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats($hotelId) {
        // Total menu items
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM menu_items WHERE hotel_id = :hotel_id"
        );
        $stmt->execute(['hotel_id' => $hotelId]);
        $totalItems = $stmt->fetchColumn();

        // Available items
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM menu_items WHERE hotel_id = :hotel_id AND is_available = 1"
        );
        $stmt->execute(['hotel_id' => $hotelId]);
        $availableItems = $stmt->fetchColumn();

        // Sold out items
        $soldOutItems = $totalItems - $availableItems;

        // Order counts by status
        $stmt = $this->pdo->prepare(
            "SELECT order_status, COUNT(*) as count FROM orders
             WHERE hotel_id = :hotel_id
             GROUP BY order_status"
        );
        $stmt->execute(['hotel_id' => $hotelId]);
        $orderCounts = [];
        while ($row = $stmt->fetch()) {
            $orderCounts[$row['order_status']] = $row['count'];
        }

        return [
            'total_items'     => $totalItems,
            'available_items' => $availableItems,
            'sold_out_items'  => $soldOutItems,
            'pending_orders'  => $orderCounts['pending'] ?? 0,
            'preparing_orders'=> $orderCounts['preparing'] ?? 0,
            'ready_orders'    => $orderCounts['ready'] ?? 0,
            'delivered_orders'=> $orderCounts['delivered'] ?? 0,
            'total_orders'    => array_sum($orderCounts),
        ];
    }
}

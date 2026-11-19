<?php
/**
 * SEU FoodLink - Order Model
 */

class Order {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Place a new order (with transaction)
     */
    public function placeOrder($orderData, $items) {
        $this->pdo->beginTransaction();
        
        try {
            // 1. Insert the main order
            $stmt = $this->pdo->prepare(
                "INSERT INTO orders (hotel_id, customer_name, customer_phone,
                 delivery_location, total_amount, order_status)
                 VALUES (:hotel_id, :customer_name, :customer_phone,
                 :delivery_location, :total_amount, 'pending')"
            );
            $stmt->execute([
                'hotel_id'          => $orderData['hotel_id'],
                'customer_name'     => $orderData['customer_name'],
                'customer_phone'    => $orderData['customer_phone'],
                'delivery_location' => $orderData['delivery_location'],
                'total_amount'      => $orderData['total_amount'],
            ]);
            $orderId = $this->pdo->lastInsertId();

            // 2. Generate and update the order number
            $orderNumber = "SEU-" . date("Ymd") . "-" . str_pad($orderId, 5, "0", STR_PAD_LEFT);
            $stmt = $this->pdo->prepare(
                "UPDATE orders SET order_number = :order_number WHERE order_id = :order_id"
            );
            $stmt->execute([
                'order_number' => $orderNumber,
                'order_id'     => $orderId,
            ]);

            // 3. Insert order items
            $stmtItem = $this->pdo->prepare(
                "INSERT INTO order_items (order_id, item_id, item_name, unit_price, quantity, subtotal)
                 VALUES (:order_id, :item_id, :item_name, :unit_price, :quantity, :subtotal)"
            );
            foreach ($items as $item) {
                $stmtItem->execute([
                    'order_id'   => $orderId,
                    'item_id'    => $item['item_id'],
                    'item_name'  => $item['item_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity'   => $item['quantity'],
                    'subtotal'   => $item['subtotal'],
                ]);
            }

            $this->pdo->commit();
            
            return [
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
            ];
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Find order by order number and phone (for tracking)
     */
    public function trackOrder($orderNumber, $phone) {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, h.hotel_name, h.phone as hotel_phone
             FROM orders o
             JOIN hotels h ON o.hotel_id = h.hotel_id
             WHERE o.order_number = :order_number AND o.customer_phone = :phone"
        );
        $stmt->execute([
            'order_number' => $orderNumber,
            'phone'        => $phone,
        ]);
        return $stmt->fetch();
    }

    /**
     * Get order items for an order
     */
    public function getOrderItems($orderId) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM order_items WHERE order_id = :order_id"
        );
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetchAll();
    }

    /**
     * Get orders for a hotel
     */
    public function getByHotel($hotelId, $status = null) {
        $sql = "SELECT o.* FROM orders o WHERE o.hotel_id = :hotel_id";
        $params = ['hotel_id' => $hotelId];

        if ($status) {
            $sql .= " AND o.order_status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY o.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get order by ID and hotel (ownership check)
     */
    public function findByIdAndHotel($orderId, $hotelId) {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, h.hotel_name, h.phone as hotel_phone
             FROM orders o
             JOIN hotels h ON o.hotel_id = h.hotel_id
             WHERE o.order_id = :order_id AND o.hotel_id = :hotel_id"
        );
        $stmt->execute(['order_id' => $orderId, 'hotel_id' => $hotelId]);
        return $stmt->fetch();
    }

    /**
     * Find order by ID
     */
    public function findById($orderId) {
        $stmt = $this->pdo->prepare(
            "SELECT o.*, h.hotel_name, h.phone as hotel_phone
             FROM orders o
             JOIN hotels h ON o.hotel_id = h.hotel_id
             WHERE o.order_id = :order_id"
        );
        $stmt->execute(['order_id' => $orderId]);
        return $stmt->fetch();
    }

    /**
     * Update order status (with transition validation)
     */
    public function updateStatus($orderId, $hotelId, $newStatus) {
        // Get current status
        $order = $this->findByIdAndHotel($orderId, $hotelId);
        if (!$order) {
            return false;
        }

        // Validate transition
        $allowed = $this->getAllowedTransitions($order['order_status']);
        if (!in_array($newStatus, $allowed)) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "UPDATE orders SET order_status = :status WHERE order_id = :order_id AND hotel_id = :hotel_id"
        );
        return $stmt->execute([
            'status'   => $newStatus,
            'order_id' => $orderId,
            'hotel_id' => $hotelId,
        ]);
    }

    /**
     * Get allowed status transitions
     */
    private function getAllowedTransitions($currentStatus) {
        $transitions = [
            'pending'          => ['accepted', 'rejected'],
            'accepted'         => ['preparing', 'cancelled'],
            'preparing'        => ['ready', 'cancelled'],
            'ready'            => ['out_for_delivery', 'cancelled'],
            'out_for_delivery' => ['delivered'],
            'delivered'        => [],
            'rejected'         => [],
            'cancelled'        => [],
        ];
        return $transitions[$currentStatus] ?? [];
    }

    /**
     * Get delivery orders for a hotel
     */
    public function getDeliveryOrders($hotelId) {
        $stmt = $this->pdo->prepare(
            "SELECT o.* FROM orders o
             WHERE o.hotel_id = :hotel_id
             AND o.order_status IN ('ready', 'out_for_delivery', 'delivered')
             ORDER BY
                CASE o.order_status
                    WHEN 'ready' THEN 1
                    WHEN 'out_for_delivery' THEN 2
                    WHEN 'delivered' THEN 3
                END,
                o.updated_at DESC"
        );
        $stmt->execute(['hotel_id' => $hotelId]);
        return $stmt->fetchAll();
    }

    /**
     * Get recent orders for hotel dashboard
     */
    public function getRecentOrders($hotelId, $limit = 10) {
        $stmt = $this->pdo->prepare(
            "SELECT o.* FROM orders o
             WHERE o.hotel_id = :hotel_id
             ORDER BY o.created_at DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':hotel_id', (int)$hotelId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

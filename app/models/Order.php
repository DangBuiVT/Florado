<?php
require_once __DIR__ . '/../../config/db.php';

class Order
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function placeOrder($userId, $orderData)
    {
        // 1. Get the cart items for the current user
        $stmt = $this->db->prepare("
                SELECT ci.item_id, ci.quantity, i.price 
                FROM cart_item ci
                JOIN items i ON ci.item_id = i.id
                WHERE ci.cart_id = (SELECT id FROM cart WHERE user_id = ?)
            ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        print_r($cartItems);
        print_r("call once");
        if (empty($cartItems)) {
            die("Cart is empty");
        }
        var_dump($orderData);
        // 2. Calculate total amount
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // 3. Insert into customer_orders
        $stmt = $this->db->prepare("
                INSERT INTO customer_orders 
                (user_id, receiver_fullname, phone, order_destination, payment, total_amount, order_datetime, estimated_arrival_datetime)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW() + INTERVAL 5 HOUR)
            ");
        $stmt->bind_param(
            "issssi",
            $userId,
            $orderData['receiver-fullname'],
            $orderData['phone'],
            $orderData['address'],
            $orderData['payment'],
            $totalAmount
        );
        $stmt->execute();

        // 4. Get the inserted order id
        $orderId = $stmt->insert_id;

        // 5. Insert each item into includes table
        $stmt = $this->db->prepare("
                INSERT INTO includes (order_id, item_id, quantity) VALUES (?, ?, ?)
            ");
        foreach ($cartItems as $item) {
            $stmt->bind_param("iii", $orderId, $item['item_id'], $item['quantity']);
            $stmt->execute();
        }

        // 6. Clear the user's cart
        $stmt = $this->db->prepare("DELETE FROM cart_item WHERE cart_id = (SELECT id FROM cart WHERE user_id = ?)");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }

    public function trackOngoingOrders($userId)
    {
        #var_dump($userId);
        $stmt = $this->db->prepare("SELECT co.order_id, co.total_amount, CAST(co.order_datetime AS DATETIME) AS order_datetime, CAST(co.estimated_arrival_datetime AS DATETIME) AS estimated_arrival_datetime, co.status, GROUP_CONCAT(i.quantity) AS quantities, GROUP_CONCAT(it.name) AS item_names FROM customer_orders co JOIN includes i ON co.order_id = i.order_id JOIN items it ON i.item_id = it.id WHERE co.user_id = ? AND co.status <> 'received' GROUP BY co.order_id ORDER BY order_datetime DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $orders = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        #var_dump($orders);
        return $orders;
    }
}

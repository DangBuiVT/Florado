<?php
require_once __DIR__ . '/../../config/db.php';

class Profile
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getUserProfile($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT  u.fname AS first_name,
                                                u.lname AS last_name,
                                                u.email,
                                                u.address,
                                                CAST(u.created_at AS DATE) AS date_joined,
                                                u.city_id,
                                                u.ward_id,
                                                c.city_name AS city,
                                                w.ward_name AS ward
                                                FROM users u
                                                LEFT JOIN cities c ON u.city_id = c.id
                                                LEFT JOIN wards w ON u.ward_id = w.id
                                                WHERE u.id = ?"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getLatestPurchases($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT order_id,
                                                total_amount,
                                                CAST(order_datetime AS DATETIME) AS order_datetime
                                                FROM customer_orders
                                                WHERE user_id = ? AND status = 'received'
                                                ORDER BY order_datetime DESC
                                                LIMIT 5"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $orders = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        return $orders;
    }

    public function updateUserProfile($userId, $data)
    {
        // Fetch the user's current hashed password
        $stmt = $this->db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        #var_dump($user, isset($data['current_password']), password_verify($data['current_password'], $user['password_hash']));
        if (!$user || !isset($data['current_password']) || !password_verify($data['current_password'], $user['password_hash'])) {
            // Password incorrect or not provided
            return false;
        }
        // Update user profile information
        $stmt = $this->db->prepare("UPDATE users SET fname = ?, lname = ?, email = ?, address = ?, city_id = ?, ward_id = ? WHERE id = ?");
        $stmt->bind_param("ssssiii", $data['first_name'], $data['last_name'], $data['email'], $data['address'], $data['city'], $data['ward'], $userId);
        return $stmt->execute();
    }
}

<?php
require_once __DIR__ . '/../../config/db.php';

class AdminDashboard {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function fetchAdminProfile($adminId) {
        $stmt = $this->db->prepare("SELECT  u.fname AS first_name,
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
            $stmt->bind_param("i", $adminId);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
    }
    public function fetchDashboardStats() {
        $stats = [];

        // Total Users and new Users in last 28 days
        $stmt = $this->db->prepare("SELECT COUNT(*) as total_users, (SELECT COUNT(*) FROM users u JOIN user_roles ur ON u.id = ur.user_id WHERE u.created_at >= NOW() - INTERVAL 28 DAY AND ur.role_id = 1) AS new_users FROM users JOIN user_roles ur ON users.id = ur.user_id WHERE ur.role_id = 1");
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stats['total_users'] = $result['total_users'];
        $stats['new_users'] = $result['new_users'];

        // Total Items sold in the last 28 days
        $stmt = $this->db->prepare("SELECT SUM(quantity) as items_sold FROM includes i JOIN customer_orders co ON i.order_id = co.order_id WHERE co.order_datetime >= NOW() - INTERVAL 28 DAY");
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stats['items_sold'] = $result['items_sold'];

        // Total Items in stock
        $stmt = $this->db->prepare("SELECT COUNT(*) as available_items FROM items WHERE in_stock > 0");
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stats['available_items'] = $result['available_items'];

        // Total Orders
        $stmt = $this->db->prepare("SELECT COUNT(*) as total_orders, (SELECT COUNT(*) FROM customer_orders WHERE order_datetime >= NOW() - INTERVAL 28 DAY) as new_orders FROM customer_orders");
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stats['total_orders'] = $result['total_orders'];
        $stats['new_orders'] = $result['new_orders'];

        return $stats;
    }
}
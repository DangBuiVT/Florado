<?php
require_once __DIR__ . '/../../config/db.php';

class Auth
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }
    public function getCities()
    {
        $stmt = $this->db->prepare("SELECT DISTINCT c.id AS cityid, c.city_name FROM cities c");
        $stmt->execute();
        $result = $stmt->get_result();
        $cities = [];
        while ($row = $result->fetch_assoc()) {
            $cities[] = $row;
        }
        return $cities;
    }
    public function getWardsbyCity($cityId)
    {
        $stmt = $this->db->prepare("SELECT id, ward_name FROM wards WHERE city_id = ?");
        $stmt->bind_param("i", $cityId);
        $stmt->execute();
        $result = $stmt->get_result();
        $wards = [];
        while ($row = $result->fetch_assoc()) {
            $wards[] = $row;
        }
        return $wards;
    }
    // Add authentication related methods here
    public function signup($userData)
    {
        // Validate and register the user

        $stmt = $this->db->prepare("INSERT INTO users (fname, lname, email, city_id, ward_id, address, password_hash, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssss", $userData['first_name'], $userData['last_name'], $userData['email'], $userData['city'], $userData['ward'], $userData['address'], $userData['password_hash']);
        $stmt->execute();

        $userId = $this->db->insert_id;
        if ($userData['role'] === 1) {
            $cartStmt = $this->db->prepare("INSERT INTO cart (user_id, created_at) VALUES (?, NOW())");
            $cartStmt->bind_param("i", $userId);
            $cartStmt->execute();
        }

        $roleStmt = $this->db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");

        $roleStmt->bind_param("ii", $userId, $userData['role']);
        $roleStmt->execute();

        $this->db->commit();
    }

    public function login($email, $password)
    {
        // Validate user credentials and log in

        $stmt = $this->db->prepare("SELECT * FROM users u JOIN user_roles ur ON u.id = ur.user_id JOIN roles r ON ur.role_id = r.role_id WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_hash'])) {
                // Successful login
                return $user;
            }
        }
        return false;
    }

    public function setRememberMeToken($userId, $hashed)
    {
        $expire = time() + 86400 * 30;
        $tokenExpires = date('Y-m-d H:i:s', $expire);


        $stmt = $this->db->prepare("UPDATE users SET remember_token = ?, expiry_date = ? WHERE id = ?");
        $stmt->bind_param("ssi", $hashed, $tokenExpires, $userId);
        $stmt->execute();
    }

    public function clearRememberMeToken($userId)
    {
        $stmt = $this->db->prepare("UPDATE users SET remember_token = NULL, expiry_date = NULL WHERE id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
    }

    public function fetchAllNonAdminUsers()
    {
        $stmt = $this->db->prepare("SELECT * FROM users u JOIN user_roles ur ON u.id = ur.user_id JOIN cities c ON u.city_id = c.id JOIN wards w ON u.ward_id = w.id WHERE ur.role_id = 1 ORDER BY u.created_at DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        return $users;
    }
}

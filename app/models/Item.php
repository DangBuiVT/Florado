<?php
require_once __DIR__ . '/../../config/db.php';

class Item
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAllItems()
    {
        $stmt = $this->db->prepare("SELECT * FROM items");
        $stmt->execute();
        $items = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    public function displayItemsWithSortingConditions($sortBy, $order, $page = 1, $itemsPerPage = 12)
    {
        $offset = ($page - 1) * $itemsPerPage;
        $stmt = $this->db->prepare("SELECT * FROM items ORDER BY $sortBy $order LIMIT ?, ?");
        $stmt->bind_param("ii", $offset, $itemsPerPage);
        $stmt->execute();
        $items = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    public function addItem($userId, $itemId, $qty)
    {

        // Get cart id (each user has one)
        $stmt = $this->db->prepare("SELECT id FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $cartId = $stmt->get_result()->fetch_assoc()['id'];

        // Insert or update quantity
        $sql = "INSERT INTO cart_item (cart_id, item_id, quantity)
                    VALUES (?, ?, ?)
                    ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $cartId, $itemId, $qty);
        $stmt->execute();
    }

    public function getCartItems($userId)
    {

        $stmt = $this->db->prepare("
                SELECT ci.quantity,
                    ci.cart_item_id AS cart_item_id,
                    i.name,
                    i.price,
                    (ci.quantity * i.price) AS total_price
                FROM cart c
                JOIN cart_item ci ON c.id = ci.cart_id
                JOIN items i ON ci.item_id = i.id
                WHERE c.user_id = ?
            ");

        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function RemoveCartItem($userId, $cartItemId)
    {
        // Get cart id
        $stmt = $this->db->prepare("SELECT id FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $cartId = $stmt->get_result()->fetch_assoc()['id'];

        // Delete specific item from cart
        $stmt = $this->db->prepare("DELETE FROM cart_item WHERE cart_id = ? AND cart_item_id = ?");
        $stmt->bind_param("ii", $cartId, $cartItemId);
        $stmt->execute();
    }

    public function searchItems($keyword)
    {
        $likeKeyword = "%" . $keyword . "%";
        $stmt = $this->db->prepare("SELECT * FROM items WHERE name LIKE ? OR description LIKE ? OR season_category LIKE ?");
        $stmt->bind_param("sss", $likeKeyword, $likeKeyword, $likeKeyword);
        $stmt->execute();
        $items = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }

    public function getItem($itemId = null)
    {
        if ($itemId) {
            $stmt = $this->db->prepare("SELECT * FROM items WHERE id = ?");
            $stmt->bind_param("i", $itemId);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM items");
        }
        $stmt->execute();
        $items = [];
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    public function updateItem($itemId, $data)
    {
        $stmt = $this->db->prepare("UPDATE items SET name = ?, description = ?, price = ?, stock = ?, season_category = ? WHERE id = ?");
        $stmt->bind_param("ssdisi", $data['name'], $data['description'], $data['price'], $data['stock'], $data['season_category'], $itemId);
        $stmt->execute();
    }

    public function deleteItem($itemId)
    {
        $stmt = $this->db->prepare("DELETE FROM items WHERE id = ?");
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
    }
}

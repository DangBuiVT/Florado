<?php
require_once __DIR__ . '/../models/Item.php';

class ProfileCartController
{
    public function get()
    {
        // Logic to retrieve cart items
        $itemModel = new Item($GLOBALS['db']);
        $cartItems = $itemModel->getCartItems($_SESSION['user']['id']);

        $viewData = [
            'cartItems' => $cartItems
        ];
        return $viewData;
    }

    public function add($itemData)
    {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $input = json_decode(file_get_contents("php://input"), true);

            $itemId = $input['item_id'] ?? null;
            $quantity = $input['quantity'] ?? 1;

            if (!isset($_SESSION['user'])) {
                echo json_encode(['success' => false, 'error' => 'User not logged in']);
                exit;
            }

            $userId = $_SESSION['user']['id'];

            $cartModel = new Item($GLOBALS['db']);
            $cartModel->AddItem($userId, $itemId, $quantity);

            // Optionally return the updated cart count
            $cartItems = $cartModel->getCartItems($userId);
            $cartCount = count($cartItems);

            echo json_encode(['success' => true, 'cart_count' => $cartCount]);
            exit;
        }
    }

    public function remove($cartItemId)
    {
        if (isset($_SESSION['user'])) {
            $userId = $_SESSION['user']['id'];
            $cartModel = new Item($GLOBALS['db']);
            $cartModel->RemoveCartItem($userId, $cartItemId);
        }
    }

    public function view()
    {
        $viewData = $this->get();
        return render(__DIR__ . '/../../resources/views/profile/cart-content.php', $viewData);
    }
}

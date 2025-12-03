<?php
require_once __DIR__ . '/../models/Item.php';
class ProfileCheckoutController
{
    // Checkout related methods would go here
    public function view()
    {
        # Get User ID from session
        $userId = $_SESSION['user']['id'] ?? null;

        $itemModel = new Item($GLOBALS['db']);
        $cartItems = $itemModel->getCartItems($userId);
        // Logic to retrieve checkout information
        $viewData = [
            "cartItems" => $cartItems
        ];

        return render(__DIR__ . '/../../resources/views/profile/checkout-section.php', $viewData);
    }
}

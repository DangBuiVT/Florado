<?php
require_once __DIR__ . '/../models/Item.php';

class AdminItemController
{
    // Controller for admin item management
    public function getItemList()
    {
        # DENY access if not admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $itemModel = new Item(db: $GLOBALS['db']);
        $items = $itemModel->getItem();

        $viewData = [
            'items' => $items
        ];
        return $viewData;
    }
    public function updateItem($itemId)
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $itemModel = new Item($GLOBALS['db']);
        $itemModel->updateItem($itemId, $_POST);

        // After update, redirect to item list if successful

    }
}

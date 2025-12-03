<?php
require_once __DIR__ . '/../models/Item.php';

class ShopItemController
{
    // Controller for item display on user side
    public function itemDisplay()
    {
        // Retrieve sorting parameters from GET request
        $sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'name'; // default sort by name
        $order = isset($_GET['order']) ? $_GET['order'] : 'ASC'; // default order ascending
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // default page 1

        $itemModel = new Item($GLOBALS['db']);
        $items = $itemModel->displayItemsWithSortingConditions($sortBy, strtoupper($order), $page);

        $totalItems = $itemModel->getAllItems();
        $totalPages = ceil(count($totalItems) / 12);

        $viewData = [
            'items' => $items,
            'totalPages' => $totalPages,
            'currentPage' => $page
        ];
        return render(__DIR__ . '/../../resources/views/shop/shop-content.php', $viewData);
    }
}

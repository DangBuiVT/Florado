<?php
require_once __DIR__ . '/../models/Item.php';
#error_reporting(E_ALL);
#ini_set('display_errors', 1);
class ShopSearchController
{

    public function searchItems()
    {
        // Retrieve search query from GET request
        $query = isset($_GET['query']) ? $_GET['query'] : '';
        $itemModel = new Item($GLOBALS['db']);
        $searchResults = $itemModel->searchItems($query);

        # If AJAX request, only return JSON data
        if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
            // Return filtered items as JSON
            header('Content-Type: application/json');
            echo json_encode(array_values($searchResults));
            exit;
        }

        # Else render full page
        $viewData = [
            'items' => $searchResults,
            'query' => $query
        ];
        return render(__DIR__ . '/../../resources/views/shop/search-section.php', $viewData);
    }
}

<?php

require_once __DIR__ . '/../models/Location.php';
class ShopMapController
{
    public function view()
    {
        // Retrieve 'site' id from GET request
        $id = $_GET['site'] ?? '1';

        if (!$id) {
            die("No site ID provided");
        }

        $locationModel = new Location($GLOBALS['db']);
        $site = $locationModel->getSites($id);

        if (!$site) {
            die("Site not found");
        }

        $viewdata = [
            'site' => $site
        ];

        return render(__DIR__ . '/../../resources/views/mapping/map.php', $viewdata);
    }
}

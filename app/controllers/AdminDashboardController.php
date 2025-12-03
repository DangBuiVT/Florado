<?php
require_once __DIR__ . '/../models/AdminDashboard.php';

class AdminDashboardController
{
    public function getAdminProfile()
    {
        # Deny access if not admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $adminDashboardModel = new AdminDashboard($GLOBALS['db']);
        $profile = $adminDashboardModel->fetchAdminProfile($_SESSION['user']['id']);

        if (!$profile) {
            die("Admin profile not found");
        }

        $viewData = [
            'profile' => $profile
        ];

        return $viewData;
    }

    public function getDashboardStats()
    {
        # Deny access if not admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $adminDashboardModel = new AdminDashboard($GLOBALS['db']);
        $stats = $adminDashboardModel->fetchDashboardStats();

        if (!$stats) {
            die("Could not retrieve dashboard statistics");
        }

        $viewData = [
            'stats' => $stats
        ];

        // render(__DIR__ . '/../../resources/views/admin/dashboard.php', $viewData);
        return $viewData;
    }

    public function view()
    {
        # Deny access if not admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $viewAdminProfile = $this->getAdminProfile();
        $viewDashboardStats = $this->getDashboardStats();
        $viewData = array_merge($viewAdminProfile, $viewDashboardStats);

        return render(__DIR__ . '/../../resources/views/admin/dashboard.php', $viewData);
    }
}

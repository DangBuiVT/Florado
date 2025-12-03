<?php
require_once __DIR__ . '/../models/Auth.php';

class AdminUserController
{
    public function getAllUsers()
    {
        # Deny access if not admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die("Access denied");
        }

        $authModel = new Auth($GLOBALS['db']);
        $users = $authModel->fetchAllNonAdminUsers();

        $viewData = [
            'users' => $users
        ];
        return $viewData;
    }
}

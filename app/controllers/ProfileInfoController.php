<?php
require_once __DIR__ . '/../models/Profile.php';

class ProfileInfoController
{
    public function getUserProfileById()
    {
        // Retrieve 'user' id from GET request
        if (isset($_SESSION['user'])) {
            // user logged in
            $userId = $_SESSION['user']['id'];
        } else {
            die("User not logged in");
        }

        $profileModel = new Profile($GLOBALS['db']);
        $profile = $profileModel->getUserProfile($userId);

        /*             echo '<pre>';
            var_dump($userId);
            var_dump($profile);
            echo '</pre>';
            exit; */

        if (!$profile) {
            die("User profile not found");
        }

        $viewData = [
            'profile' => $profile
        ];
        # render(__DIR__ . '/../../resources/views/profile/profile-main.php', $viewData);
        return $viewData;
    }

    public function getUserLatestPurchases()
    {
        // Retrieve 'user' id from GET request
        if (isset($_SESSION['user'])) {
            // user logged in
            $userId = $_SESSION['user']['id'];
        } else {
            die("User not logged in");
        }

        $profileModel = new Profile($GLOBALS['db']);
        $latestPurchases = $profileModel->getLatestPurchases($userId);

        $viewData = [
            'latestPurchases' => $latestPurchases
        ];

        #render(__DIR__ . '/../../resources/views/profile/profile-main.php', $viewData);
        return $viewData;
    }

    public function updateUserProfile($data)
    {
        // Implementation for updating user profile goes here
        if (isset($_SESSION['user'])) {
            // user logged in
            $userId = $_SESSION['user']['id'];
        } else {
            die("User not logged in");
        }

        $profileModel = new Profile($GLOBALS['db']);
        #var_dump($data);
        $result = $profileModel->updateUserProfile($userId, $data);

        if (!$result) {
            die("Failed to update user profile");
        }

        // Optionally, you can return the updated profile data

    }

    public function view()
    {
        $viewProfileData = $this->getUserProfileById();
        $viewLatestPurchases = $this->getUserLatestPurchases();
        $viewData = array_merge($viewProfileData, $viewLatestPurchases);

        return render(__DIR__ . '/../../resources/views/profile/profile-main.php', $viewData);
    }
}

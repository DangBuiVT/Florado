<?php
require_once __DIR__ . '/../models/Order.php';

class ProfileOrderController
{
    public function placeOrder()
    {
        $userId = $_SESSION['user']['id'] ?? null;

        $orderModel = new Order($GLOBALS['db']);
        $orderModel->placeOrder($userId, $_POST);

        header("location: /individual_pj/public/profile/order/ongoingOrder");
    }

    public function ongoingOrder()
    {
        $userId = $_SESSION['user']['id'] ?? null;

        $orderModel = new Order($GLOBALS['db']);
        $ongoingOrders = $orderModel->trackOngoingOrders($userId);
        #var_dump($ongoingOrders);
        $viewData = [
            'ongoingOrders' => $ongoingOrders
        ];
        return render(__DIR__ . '/../../resources/views/profile/delivery-section.php', $viewData);
    }
}

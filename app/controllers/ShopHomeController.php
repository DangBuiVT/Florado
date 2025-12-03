<?php
class ShopHomeController
{

    public function index()
    {
        // Hiện tại không có data gì, nhưng vẫn gọi render để giữ cấu trúc
        return render(__DIR__ . "/../../resources/views/home/home-content.php");
    }
}

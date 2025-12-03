<?php

$isAdmin = isset($_GET['as']) && $_GET['as'] === 'admin';
$current_page = $_GET['page'] ?? 'home';
$role = $_SESSION ? $_SESSION['user']['role'] : 'guest';
$isUserVisitor = $role === 'user' || $role === 'guest';
$base_dir = '/individual_pj/public';
?>

<?php if ($isUserVisitor): ?>
    <nav class="h-full flex flex-col lg:flex-row items-center gap-5 mt-11 lg:mt-0">
        <a href="<?= $base_dir ?>"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'home' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="home-nav">
            Home
        </a>
        <a href="<?= $base_dir ?>/shop/item/itemDisplay"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'shop' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="shop-nav">
            Shop
        </a>
        <a href="<?= $base_dir ?>/shop/search/searchItems"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'search' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="coll-nav">
            Search
        </a>
        <a href="<?= $base_dir ?>/shop/map/view?site=1"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent text-md w-full lg:w-auto <?= $current_page === 'map' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="map-nav">
            We on the Map
        </a>
    </nav>
<?php else: ?>
    <nav class="h-full flex flex-col lg:flex-row items-center gap-5 mt-11 lg:mt-0">
        <a href="<?= $base_dir ?>"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'home' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="admin-dashboard-nav">
            Dashboard
        </a>
        <a href="<?= $base_dir ?>/shop/item/itemDisplay"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'shop' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="admin-users-nav">
            Users
        </a>
        <a href="<?= $base_dir ?>/shop/search/searchItems"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'search' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="admin-items-nav">
            Items
        </a>
        <a href="<?= $base_dir ?>/shop/map/view?site=1"
            class="flex justify-center h-full lg:px-2 xl:px-4 flex items-center text-white cursor-pointer border-2 border-transparent w-full lg:w-auto <?= $current_page === 'map' ? 'opacity-100 font-bold text-lg' : 'opacity-75 font-semibold text-md ' ?> hover:opacity-100"
            id="admin-orders-nav">
            Orders
        </a>
    </nav>
<?php endif; ?>
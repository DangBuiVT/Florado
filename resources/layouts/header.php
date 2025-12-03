<?php
/* if (session_status() === PHP_SESSION_NONE) {
    session_start();
} */
$isLoggedIn = isset($_SESSION['user']);
$isAdmin = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../../../public/css/style.css">
    <title>Florado Shop</title>
</head>

<body class="flex flex-col min-h-screen overflow-x-hidden">
    <header class="fixed top-0 flex justify-between items-center w-full bg-[#250C5B] h-10 lg:h-20 px-6 lg:px-12 z-50">
        <div class="logo-and-name h-full flex items-center gap-2 cursor-pointer" id="logo-and-name">
            <iconify-icon icon="lucide-lab:flower-tulip" class="text-white text-2xl lg:text-4xl"></iconify-icon>
            <div class="send-flowers font-semibold text-white text-2xl lg:text-4xl">Florado</div>
        </div>
        <div class="hidden lg:flex h-full">
            <?php include "nav.php" ?>
        </div>
        <?php if (!$isLoggedIn): ?>
            <div class="hidden lg:flex items-center gap-4">
                <a href="../../shop/auth/login" class="text-white text-md font-semibold p-2">
                    Login
                </a>
                <a href="../../shop/auth/signup" class="text-white text-md font-semibold p-2 bg-[#AA533D]">
                    Register
                </a>
            </div>
        <?php else: ?>
            <?php if (!$isAdmin): ?>
                <div class="hidden lg:flex items-center gap-4">
                    <a href="/individual_pj/public/profile/cart/view" class="text-white text-md font-semibold p-2 flex items-center">
                        <iconify-icon icon="mdi:cart-outline" class="text-white text-4xl"></iconify-icon>
                    </a>
                    <a href="/individual_pj/public/profile/info/view" class="text-white text-md font-semibold p-2 flex items-center">
                        <iconify-icon icon="mdi:account-circle" class="text-white text-4xl"></iconify-icon>
                    </a>
                <?php endif; ?>
                <a href="../../shop/auth/logout" class="text-white text-md font-semibold p-2 bg-[#AA533D]">
                    Log Out
                </a>
                </div>
            <?php endif; ?>
            <button id="menu-btn" class="relative lg:hidden text-white text-3xl z-60">
                <iconify-icon icon="mdi:menu"></iconify-icon>
            </button>
    </header>
    <div id="mobile-menu" class="lg:hidden hidden fixed bg-gray-900 w-full px-6 pb-4 z-50">
        <button id="menu-btn-mobile" class="absolute right-6 top-2 lg:hidden text-white text-3xl z-60">
            <iconify-icon icon="mdi:menu"></iconify-icon>
        </button>
        <?php include "nav.php" ?>
        <?php if (!$isLoggedIn): ?>
            <div class="mt-4 flex flex-col gap-2">
                <a href="../../shop/auth/login" class="text-white font-semibold p-2 border-2 border-gray-700 text-center">
                    Login
                </a>
                <a href="../../shop/auth/signup" class="text-white font-semibold p-2 bg-[#AA533D] text-center">
                    Register
                </a>
            </div>
        <?php else: ?>
            <div class="mt-4 flex flex-col gap-2">
                <a href="/individual_pj/public/profile/cart/view" class="text-white font-semibold p-2 border-2 border-gray-700 text-center">
                    Cart
                </a>
                <a href="/individual_pj/public/profile/info/view" class="text-white font-semibold p-2 border-2 border-gray-700 text-center">
                    Profile
                </a>
                <a href="/individual_pj/public/shop/auth/logout" class="text-white font-semibold p-2 bg-[#AA533D] text-center">
                    Logout
                </a>
            </div>
        <?php endif; ?>
    </div>
    <main class="flex flex-col items-center mt-10 lg:mt-20 overflow-y-auto bg-[#f5f5f5] flex-grow overflow-x-hidden relative">
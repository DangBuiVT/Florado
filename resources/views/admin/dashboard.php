<?php
#var_dump($stats);
?>
<h1 class="text-4xl text-[#250c5b] font-bold text-center mt-10">Dashboard</h1>
<div class="flex flex-col md:flex-row gap-10 justify-center items-stretch min-h-screen w-full px-10 py-10 mb-10">
    <div class="md:flex-[1] flex flex-col gap-4 bg-[#250C5B]/25 p-6 rounded-lg shadow-md w-full ">
        <h2 class="text-4xl lg:text-2xl font-bold text-[#250c5b] text-center">Profile Information</h2>
        <div class="w-2/5 h-auto mx-auto rounded-full overflow-hidden">
            <img src="/individual_pj/public/image/blankpfp.png" alt="" class="w-full h-full object-cover">
        </div>
        <div class="flex flex-col gap-5">
            <div class="flex md:flex-col lg:flex-row lg:justify-between">
                <span class="text-lg font-medium">Name:</span>

                <span class="md:text-lg lg:text-base text-gray-600"><?php echo htmlspecialchars($profile['first_name']) . ' ' . htmlspecialchars($profile['last_name']); ?></span>

            </div>
            <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
            <div class="flex  md:flex-col lg:flex-row lg:justify-between">
                <span class="text-lg font-medium">Email:</span>

                <span class="md:text-lg lg:text-base text-gray-600"><?php echo htmlspecialchars($profile['email']); ?></span>

            </div>
            <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
            <div class="flex gap-6 flex-col">
                <span class="text-lg font-medium">Address:</span>

                <span class="md:text-lg lg:text-base text-gray-600 ml-auto"><?php echo htmlspecialchars($profile['address'] . ', ' . $profile['ward'] . ', ' . $profile['city']); ?></span>
            </div>
            <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
            <div class="flex  md:flex-col lg:flex-row lg:justify-between">
                <span class="text-lg font-medium">Started on:</span>
                <span class="md:text-lg lg:text-base text-gray-600"><?= date('d/m/Y', strtotime($profile['date_joined'])); ?></span>
            </div>
        </div>
        <button type="button" id="edit-profile" class="bg-[#250C5B] text-white font-bold py-2 px-4 mt-10 rounded-lg">Update Profile</button>
    </div>
    <div class="flex flex-[2] flex-col w-full gap-10 items-center">
        <div class="flex flex-col p-4 rounded-lg shadow-md w-full">

            <div class="flex flex-wrap gap-6 items-stretch w-full">

                <h3 class="text-2xl font-semibold flex flex-col justify-center min-w-[75px] md:min-w-[100px] basis-1/4">USER</h3>

                <div class="flex-grow flex flex-wrap gap-6">
                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['total_users'] ?></div>
                        <h4 class="text-xl font-semibold">Total Users</h4>
                        <div class="text-black/70 text-center">Number of registered users on the platform.</div>
                    </div>

                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['new_users'] ?></div>
                        <h4 class="text-xl font-semibold text-center">New Users <br class="lg:hidden">within 28 days</h4>
                        <div class="text-black/70 text-center">Number of newly registered users on the platform.</div>
                    </div>
                </div>

                <h3 class="text-2xl font-semibold flex flex-col justify-center min-w-[75px] md:min-w-[100px] basis-1/4 mt-6">ORDERS</h3>

                <div class="flex-grow flex flex-wrap gap-6 mt-6">
                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['total_orders'] ?></div>
                        <h4 class="text-xl font-semibold">Total Orders</h4>
                        <div class="text-black/70 text-center">Number of orders placed on the platform.</div>
                    </div>

                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['new_orders'] ?></div>
                        <h4 class="text-xl font-semibold text-center">New Orders <br class="lg:hidden">within 28 days</h4>
                        <div class="text-black/70 text-center">Number of newly placed orders on the platform.</div>
                    </div>
                </div>

                <h3 class="text-2xl font-semibold flex flex-col justify-center min-w-[75px] md:min-w-[100px] basis-1/4 mt-6">ITEMS</h3>

                <div class="flex-grow flex flex-wrap gap-6 mt-6">
                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['items_sold'] ?></div>
                        <h4 class="text-xl font-semibold text-center">Total items sold</h4>
                        <div class="text-black/70 text-center">Number of items sold on the platform.</div>
                    </div>

                    <div class="bg-[#250C5B]/25 p-4 rounded-lg shadow-md flex flex-col items-center gap-4 basis-[calc(50%-12px)]">
                        <div class="text-6xl font-bold text-[#250c5b]"><?= $stats['available_items'] ?></div>
                        <h4 class="text-xl font-semibold text-center">Different Available Items</h4>
                        <div class="text-black/70 text-center">Number of available items on the platform.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
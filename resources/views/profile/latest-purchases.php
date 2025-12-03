<?php if (!$editable): ?>
    <div class="flex flex-[3] flex-col w-full gap-10">
        <div class="flex-[1]">
            <button id="ongoing-deliveries" class="bg-[#250C5B] text-white text-3xl font-semibold py-4 px-4 rounded-lg w-full flex items-center justify-center gap-4">Ongoing Deliveries
                <iconify-icon icon="mdi:truck-fast" width="32" height="32" class="inline-block ml-2 "></iconify-icon>
            </button>
        </div>
        <div class="flex-[5] border-2 border-[#250C5B]/25 p-6 rounded-lg shadow-md w-full flex flex-col gap-4 items-center">
            <h2 class="text-3xl font-semibold">Your Latest Purchases</h2>
            <ul class="flex flex-col gap-2 w-full overflow-y-auto max-h-96">
                <?php if (empty($latestPurchases)): ?>
                    <li class="text-gray-600">You have no recent purchases.</li>
                <?php else: ?>
                    <?php foreach ($latestPurchases as $purchase): ?>
                        <li class="flex flex-[1] flex-col gap-6 justify-between items-center w-full border-2 border-[#250C5B]/25 p-4 rounded-xl shadow-sm h-30">

                            <div class="flex justify-between items-center w-full">
                                <h3 class="text-2xl text-[#250C5B] font-semibold">Order #<?php echo htmlspecialchars($purchase['order_id']); ?> </h3>
                                <h4>Ordered on: <?php echo htmlspecialchars($purchase['order_date']); ?></h4>
                            </div>

                            <h4 class="text-[#250C5B] font-semibold ml-auto text-xl"><?php echo number_format($purchase['total_amount'] * 1000); ?> VND</h4>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

    </div>

<?php endif; ?>

<script>
    const ongoingDeliveriesBtn = document.getElementById("ongoing-deliveries");
    if (ongoingDeliveriesBtn) {
        ongoingDeliveriesBtn.addEventListener("click", () => {
            window.location.href = "/individual_pj/public/profile/order/ongoingOrder";
        });
    }
</script>
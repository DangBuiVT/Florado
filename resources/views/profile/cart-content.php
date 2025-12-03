<?php
#var_dump($cartItems);
?>

<?php if (isset($_SESSION['user'])): ?>
    <!-- DISPLAY CART INFORMATION -->
    <h2 class="text-4xl text-[#250c5b] font-bold mb-10 mt-20">Your Shopping Cart</h2>
    <?php if (empty($cartItems)): ?>
        <p>Your cart is empty.</p>
        <div id="purchase-btn" class="flex justify-end mt-4">
            <button class="px-4 py-2 bg-[#250c5b] text-white font-bold rounded hover:bg-[#250c5b]/75" disabled>Proceed to Checkout</button>
        </div>
        <div class="w-4/5 bottom-10 absolute text-2xl mt-20 flex justify-end items-center cursor-default">Total cart price: <span class="text-[#250c5b] font-bold ml-10 text-3xl">0 VND</span></div>
    <?php else: ?>
        <table class="w-4/5 table-auto border-collapse border border-[#250c5b] mx-10 ">
            <thead>
                <tr>
                    <th class="border border-[#250c5b] py-2">Index</th>
                    <th class="border border-[#250c5b] px-4 py-2">Item</th>
                    <th class="border border-[#250c5b] px-4 py-2">Quantity</th>
                    <th class="border border-[#250c5b] px-4 py-2">Price</th>
                    <th class="border border-[#250c5b] px-4 py-2">Total</th>
                    <th class="border border-[#250c5b] px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $index => $item): ?>
                    <tr>
                        <td class="border border-[#250c5b] py-2 text-center"><?php echo $index + 1; ?></td>
                        <td class="border border-[#250c5b] px-4 py-2 text-center"><?php echo htmlspecialchars($item['name']); ?></td>
                        <td class="border border-[#250c5b] px-4 py-2 text-center"><?php echo $item['quantity']; ?></td>
                        <td class="border border-[#250c5b] px-4 py-2 text-center"><?php echo number_format($item['price'] * 1000); ?> VND</td>
                        <td class="border border-[#250c5b] px-4 py-2 text-center"><?php echo number_format($item['price'] * $item['quantity'] * 1000); ?> VND</td>
                        <td class="border border-[#250c5b]">
                            <form action="index.php?page=cart&action=remove" method="POST" class="flex justify-center items-center">
                                <input type="hidden" name="cart_item_id" value="<?php echo $item['cart_item_id']; ?>">
                                <button type="submit" class="text-red-500 font-bold hover:text-red-700 px-4 py-2 w-full">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button id="purchase-btn" class="mt-4 px-4 py-2 bg-[#250c5b] text-white font-bold rounded hover:bg-[#250c5b]/75">Proceed to Checkout</button>
        <div class="w-4/5 bottom-10 absolute text-2xl mt-20 flex justify-end items-center">Total cart price: <span class="text-[#250c5b] font-bold ml-10 text-3xl"><?php echo number_format(array_sum(array_column($cartItems, 'total_price')) * 1000); ?> VND</span></div>
    <?php endif; ?>
<?php else: ?>
    <p>User is not logged in.</p>
<?php endif; ?>

<script>
    const purchaseBtn = document.getElementById("purchase-btn");
    if (purchaseBtn) {
        purchaseBtn.addEventListener("click", () => {
            window.location.href = "/individual_pj/public/profile/checkout/view";
        });
    }
</script>
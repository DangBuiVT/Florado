<section class="flex flex-col gap-8 w-full px-4 py-10 items-center relative ">
    <a href="/individual_pj/public/profile/cart/view" id="back-to-cart-from-checkout-btn" class="absolute top-10 left-10 text-lg font-bold text-white px-4 py-2 bg-[#250c5b] rounded-full">BACK</a>
    <h1 class="text-4xl font-bold text-[#250c5b]">Checkout</h1>

    <!-- Customer Info -->
    <form id="checkout-form" action="/individual_pj/public/profile/order/placeOrder" method="POST" class="w-full max-w-3xl flex flex-col items-center gap-8">

        <div class="flex flex-col gap-2 w-full p-6 border-2 border-[#250c5b] rounded-lg items-center">
            <h3 class="text-2xl font-bold text-[#250c5b] mb-6">Receiver Information</h3>

            <div class="grid grid-cols-[30%_70%] gap-2 w-full items-center mb-4">
                <label for="receiver-fullname" class="font-semibold text-lg">Receiver full name</label>
                <input type="text" id="receiver-fullname" name="receiver-fullname" class="px-2 py-1 border border-gray-300 rounded w-full focus:outline-none">
            </div>

            <div class="grid grid-cols-[30%_70%] gap-2 w-full items-center mb-4">
                <label for="phone" class="font-semibold text-lg">Phone</label>
                <input type="text" id="phone" name="phone" class="px-2 py-1 border border-gray-300 rounded w-full focus:outline-none">
            </div>

            <div class="grid grid-cols-[30%_70%] gap-2 w-full items-center mb-4">
                <label for="address" class="font-semibold text-lg">Detailed address</label>
                <input type="text" id="address" name="address" class="px-2 py-1 border border-gray-300 rounded w-full focus:outline-none">
            </div>
        </div>

        <!-- Order Summary -->
        <div class="order-summary p-6 border-2 border-[#250c5b] rounded-lg w-full flex flex-col items-center gap-6">
            <h3 class="text-2xl font-bold text-[#250c5b]">Your Order Items</h3>
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="border border-[#250c5b] py-2 text-[#250c5b] text-lg">Item</th>
                        <th class="border border-[#250c5b] py-2 text-[#250c5b] text-lg">Quantity</th>
                        <th class="border border-[#250c5b] py-2 text-[#250c5b] text-lg">Price</th>
                        <th class="border border-[#250c5b] py-2 text-[#250c5b] text-lg">Item Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td class="border border-[#250c5b] py-2 text-center"><?= $item['name'] ?></td>
                            <td class="border border-[#250c5b] py-2 text-center"><?= $item['quantity'] ?></td>
                            <td class="border border-[#250c5b] py-2 text-center"><?= number_format($item['price'] * 1000) ?> VND</td>
                            <td class="border border-[#250c5b] py-2 text-center"><?= number_format($item['price'] * $item['quantity'] * 1000) ?> VND</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="text-xl font-bold text-[#250c5b] mt-4">
                Total:
                <strong>
                    <?php $total = 0;
                    foreach ($cartItems as $item) {
                        $total += $item['price'] * $item['quantity'];
                    }
                    echo number_format($total * 1000);
                    ?> VND
                </strong>
            </div>
        </div>

        <!-- Payment -->
        <div class="p-6 border-2 border-[#250c5b] rounded-lg w-full flex flex-col items-center gap-6">
            <h3 class="text-2xl font-bold text-[#250c5b]">Payment Method</h3>
            <div class="flex gap-6 justify-around w-full">
                <label class="flex gap-2 items-center">
                    <input type="radio" name="payment" value="cod" checked class="accent-[#250c5b] scale-150">
                    <span>
                        <iconify-icon icon="mdi:cash" width="24" height="24" class="flex items-center"></iconify-icon>
                    </span>
                    Cash on Delivery
                </label>
                <label class="flex gap-2 items-center">
                    <input type="radio" name="payment" value="internet-banking" class="accent-[#250c5b] scale-150">
                    <span>
                        <iconify-icon icon="mdi:bank" width="24" height="24" class="flex items-center"></iconify-icon>
                    </span>
                    Internet Banking
                </label>
                <label class="flex gap-2 items-center">
                    <input type="radio" name="payment" value="credit-card" class="accent-[#250c5b] scale-150">
                    <span>
                        <iconify-icon icon="mdi:credit-card" width="24" height="24" class="flex items-center"></iconify-icon>
                    </span>
                    Credit Card
                </label>
            </div>

        </div>

        <!-- Place Order -->
        <button type="submit" class="bg-[#250c5b] text-white text-3xl font-bold py-2 px-4 rounded-full mt-10 w-1/3">Place Order</button>
    </form>
</section>

<script>
    // Check empty fields before submitting the form
    const checkoutForm = document.getElementById("checkout-form");
    checkoutForm.addEventListener("submit", (event) => {
        const fullname = document.getElementById("receiver-fullname").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const address = document.getElementById("address").value.trim();

        if (!fullname || !phone || !address) {
            event.preventDefault();
            alert("Please fill in all required fields.");
        } else if (!/^\d{10}$/.test(phone)) {
            event.preventDefault();
            alert("Please enter a valid phone number (10 digits).");
        }


    });
</script>
<?php

$uri = $_SERVER['REQUEST_URI'];
$base_uri = strstr($uri, '?', true) ?: $uri;
$uri_before_page = strstr($uri, 'page', true) ?: $base_uri;

#print_r($base_uri);
#print_r($uri_before_page);

$isLoggedIn = isset($_SESSION['user']);

?>

<div class="flex flex-col items-center justify-center px-10 py-16">
    <h1 class=" text-[#250c5b] font-bold text-4xl">Your Garden Here:</h1>
    <div class="w-full px-10 py-10">
        <!-- Shop content goes here -->
        <!-- Display 3 items per row using Tailwind -->
        <?php // Search - Sort by name - Sort by season - Sort by price 
        ?>
        <div class="flex justify-center mb-10 px-10 w-full gap-5">
            <select id="sort-select" class="border border-gray-300 rounded px-4 py-2 text-center">
                <option class="text-center" value="name">Sort by Name</option>
                <option class="text-center" value="season_category">Sort by Season</option>
                <option class="text-center" value="price">Sort by Price</option>
            </select>
            <select id="sort-order-select" class="border border-gray-300 rounded px-4 py-2 text-center">
                <option class="text-center" value="asc">Ascending</option>
                <option class="text-center" value="desc">Descending</option>
            </select>
            <button id="filter-btn" type="button" class="px-4 py-2 bg-[#250c5b] text-lg font-bold text-white rounded hover:bg-[#250c5b]/75">Apply Sort</button>
        </div>
        <div id="shop-items" class="flex flex-wrap justify-center -mx-2 gap-5">
            <?php
            foreach ($items as $item):
            ?>
                <div class="w-full md:w-[30%] mb-6 flex">
                    <div class="card bg-white shadow rounded-lg flex flex-col w-full ">
                        <img src="../../../public<?php echo $item['image_url']; ?>" class="card-img-top w-full h-48 object-cover rounded-t-lg" alt="<?php echo $item['name']; ?>" loading="lazy">
                        <div class="card-body p-4 flex-1 flex flex-col">
                            <h5 class="card-title text-2xl font-bold mb-5"><?php echo $item['name']; ?></h5>
                            <p class="card-text text-gray-700 mb-2 flex-1"><?php echo $item['description']; ?></p>
                            <p class="card-text text-lg text-gray-500 mt-auto flex items-center justify-between">Price: <span class="font-bold text-[#250c5b] text-2xl ml-auto"><?php echo number_format($item['price'] * 1000); ?> VND</span></p>
                        </div>
                        <div class="flex justify-between items-center p-4 gap-2">
                            <label for="item-qty" class="text-gray-700">Quantity:</label>
                            <input type="number" data-item-id="<?= $item['id']; ?>" min="1" value="1" class="item-qty px-2 py-1 border border-gray-300 rounded w-1/5 focus:outline-none">
                            <button type="button" data-item-id="<?= $item['id']; ?>" <?php if (!$isLoggedIn) {
                                                                                            echo 'disabled';
                                                                                        } ?>
                                class="add-to-cart-btn ml-auto px-4 py-2 bg-[#250c5b] text-lg font-bold text-white rounded hover:bg-[#250c5b]/75 w-1/2 self-end">Add to Cart</button>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    <div class="flex justify-between items-center gap-4">
        <?php if ($currentPage != 1): ?>
            <button id="prev-page-btn" type="button" class="mt-4 px-4 py-2 bg-[#250c5b] text-lg font-bold text-white rounded hover:bg-[#250c5b]/75">Previous Page</button>
        <?php endif; ?>
        <?php if ($currentPage < $totalPages): ?>
            <button id="next-page-btn" type="button" class="mt-4 px-4 py-2 bg-[#250c5b] text-lg font-bold text-white rounded hover:bg-[#250c5b]/75">Next Page</button>
        <?php endif; ?>
    </div>
</div>

<script>
    const prevPageBtn = document.getElementById("prev-page-btn");
    if (prevPageBtn) {
        prevPageBtn.addEventListener("click", () => {
            window.location.href = `<?= $uri_before_page ?>page=<?= $currentPage - 1 ?>`;
        });
    }

    const nextPageBtn = document.getElementById("next-page-btn");
    if (nextPageBtn) {
        nextPageBtn.addEventListener("click", () => {
            window.location.href = `<?= $base_uri === $uri_before_page ? $base_uri . '?' : $uri_before_page ?>page=<?= $currentPage + 1 ?>`;
        });
    }

    const addToCartBtns = document.querySelectorAll(".add-to-cart-btn");
    if (addToCartBtns) {
        addToCartBtns.forEach((addToCartBtn) => {
            addToCartBtn.addEventListener("click", () => {
                const itemId = addToCartBtn.dataset.itemId;
                const qtyInput = document.querySelector(`.item-qty[data-item-id='${itemId}']`);
                const qty = qtyInput ? parseInt(qtyInput.value) : 1;

                // Send POST request
                fetch("/individual_pj/public/profile/cart/add", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            item_id: itemId,
                            quantity: qty
                        }),
                    })
                    .then((res) => res.json())
                    .then((data) => {
                        if (data.success) {
                            alert("Item added to cart!");
                            // Optionally update cart count in header
                            // document.getElementById("cart-count").textContent = data.cart_count;
                        } else {
                            alert("Failed to add item: " + data.error);
                        }
                    })
                    .catch((err) => console.error("AJAX error:", err));
            });
        });
    }

    const filterBtn = document.getElementById("filter-btn");
    if (filterBtn) {
        filterBtn.addEventListener("click", () => {
            const selectedSort = document.getElementById("sort-select").value;
            const sortOrder = document.getElementById("sort-order-select").value;
            window.location.href = `<?= $base_uri ?>?sort=${selectedSort}&order=${sortOrder}&page=1`;
        });
    }
</script>
<div class="mb-10 py-16 px-10 flex flex-col items-center w-full">
    <h1 class="text-4xl font-bold text-[#250c5b]">Search</h1>
    <form id="search-form" class="mt-10 flex-[6] relative w-1/2">
        <input type="text" name="query" placeholder="Search..." class="border border-gray-300 rounded-lg px-4 py-2 w-full">
        <button type="submit" class="flex items-center absolute right-4 top-3 text-gray-400 hover:text-black text-xl">
            <iconify-icon icon="mdi:magnify"></iconify-icon>
        </button>
    </form>
    <div id="search-results" class="relative w-full mt-10 flex justify-center flex-wrap gap-5"></div>
</div>

<script>
    function renderItemCard(item) {
        return `
        <a href="/individual_pj/public/shop/search/searchItems" class="block absolute -top-20 left-0 md:left-10 text-lg md:text-2xl font-semibold md:font-bold">Back</a>
        <div class="w-full md:w-[30%] mb-6 flex">
            <div class="card bg-white shadow rounded-lg flex flex-col w-full">
                <img src="/individual_pj/public${item.image_url}" 
                    class="card-img-top w-full h-48 object-cover rounded-t-lg"
                    alt="${item.name}" loading="lazy">

                <div class="card-body p-4 flex-1 flex flex-col">
                    <h5 class="card-title text-2xl font-bold mb-5">${item.name}</h5>
                    <p class="card-text text-gray-700 mb-2 flex-1">${item.description}</p>
                    <p class="card-text text-lg text-gray-500 mt-auto flex items-center justify-between">
                        Price:
                        <span class="font-bold text-[#250c5b] text-2xl ml-auto">
                            ${Number(item.price * 1000).toLocaleString()} VND
                        </span>
                    </p>
                </div>

                <div class="flex justify-between items-center p-4 gap-2">
                    <label class="text-gray-700">Quantity:</label>

                    <input type="number" min="1" value="1"
                        data-item-id="${item.id}"
                        class="item-qty px-2 py-1 border border-gray-300 rounded w-1/5">

                    <button type="button"
                        data-item-id="${item.id}"
                        class="add-to-cart-btn ml-auto px-4 py-2 bg-[#250c5b] text-lg font-bold text-white rounded hover:bg-[#250c5b]/75 w-1/2">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>`;
    }

    const searchForm = document.getElementById("search-form");
    const searchResults = document.getElementById("search-results");
    if (searchForm && searchResults) {
        searchForm.addEventListener("submit", (e) => {
            // Redirect to shop page with search query
            e.preventDefault();
            const formData = new FormData(searchForm);
            const query = formData.get("query").trim();

            fetch("/individual_pj/public/shop/search/searchItems?query=" +
                    encodeURIComponent(query) + "&ajax=1", {
                        method: "GET",
                        credentials: "same-origin",
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    }
                )
                .then((res) => res.json())
                .then((data) => {
                    searchResults.innerHTML = "";
                    if (data.length === 0) {
                        searchResults.innerHTML = "<p>No items found.</p>";
                        return;
                    }
                    data.forEach((item) => {
                        searchResults.innerHTML += renderItemCard(item);
                    });
                })
                .catch((err) => console.error(err));
        });
    }
</script>
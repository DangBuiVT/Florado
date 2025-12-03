<?php
#var_dump($users);
?>

<h1 class="text-4xl text-[#250c5b] font-bold text-center mt-10">Manage Items</h1>
<table class="w-4/5 mt-10 mb-20 border-collapse border-4 border-[#250c5b] text-center">
    <tr>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">ID</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Name</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Season/Type</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Price</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">In stock</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Actions</th>
    </tr>
    <?php foreach ($items as $item): ?>
        <tr>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($item['id']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($item['name']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars(ucwords($item['season_category'])) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= number_format($item['price'] * 1000) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($item['in_stock']) ?></td>
            <td class="border-2 border-[#250c5b] p-2">
                <div class="flex justify-center items-center gap-4">
                    <form action="index.php?as=admin&page=items&action=update&id=<?= htmlspecialchars($item['id']) ?>" method="POST">
                        <div id="upd-btn">
                            <input type="hidden" name="_method" value="UPDATE">
                            <button type="submit" class="text-black bg-yellow-500 hover:bg-yellow-700 px-4 py-2 rounded-lg font-semibold">Update</button>
                        </div>
                    </form>
                    <form action="index.php?as=admin&page=items&action=delete&id=<?= htmlspecialchars($item['id']) ?>" method="POST">
                        <div id="del-btn">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-white bg-red-500 hover:bg-red-700 px-4 py-2 rounded-lg font-semibold">Delete</button>
                        </div>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    <!-- Add item button -->
    <tr>
        <td colspan="6" class="border-2 border-[#250c5b] py-4 py-4">
            <form method="POST" class="flex flex-col md:flex-row justify-center items-center gap-6">
                <input type="text" name="name" placeholder="Item Name" required class="px-2 py-1 border border-gray-300 rounded-md">
                <select name="season-type" id="season-type" class="px-2 py-1 border border-gray-300 rounded-md" required>
                    <option value="" disabled selected>Select Season/Type</option>
                    <option value="spring">Spring</option>
                    <option value="summer">Summer</option>
                    <option value="autumn">Autumn</option>
                    <option value="winter">Winter</option>
                    <option value="tool">Tool</option>
                </select>
                <input type="number" name="price" placeholder="Price (x1000 VND)" required class="px-2 py-1 border border-gray-300 rounded-md">
                <input type="number" name="in_stock" placeholder="In-stock number" required class="px-2 py-1 border border-gray-300 rounded-md">
                <button type="submit" class="text-white bg-green-500 rounded-lg hover:bg-green-700 px-4 py-2 font-semibold">Add Item</button>
            </form>
        </td>
    </tr>
</table>
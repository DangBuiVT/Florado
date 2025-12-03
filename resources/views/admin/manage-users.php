<?php
#var_dump($users);
?>

<h1 class="text-4xl text-[#250c5b] font-bold text-center mt-10">Manage Users</h1>
<table class="w-4/5 mt-10 border-collapse border-4 border-[#250c5b] text-center">
    <tr>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">ID</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">First Name</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Last Name</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Email</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">City</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Ward</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Address</th>
        <th class="border-2 border-b-4 border-[#250c5b] p-2">Time created</th>
    </tr>
    <?php foreach ($users as $id => $user): ?>
        <tr>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($id + 1) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['fname']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['lname']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['email']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['city_name']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['ward_name']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['address']) ?></td>
            <td class="border-2 border-[#250c5b] p-2"><?= htmlspecialchars($user['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
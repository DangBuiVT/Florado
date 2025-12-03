<?php
#var_dump($ongoingOrders);
?>

<div class="mb-6 flex flex-col items-center px-10 py-16 w-full">
    <h1 class="text-4xl font-bold text-[#250C5B]">Your Ongoing Deliveries</h1>
    <?php if (!empty($ongoingOrders)): ?>
        <ul class="mt-4 w-full flex flex-col items-center gap-6">
            <?php foreach ($ongoingOrders as $order): ?>
                <li class="flex flex-col md:block mb-4 p-4 border-2 border-[#250C5B]/25 rounded-lg shadow-md w-3/5 relative">
                    <h2 class="text-2xl font-semibold text-[#250C5B] mb-2">Order #<?php echo htmlspecialchars($order['order_id']); ?></h2>
                    <div class="absolute top-4 right-4 text-right">
                        <p class="mb-1">Order Date: <strong><?php echo (new DateTime($order['order_datetime']))->format('d/m/Y H:i'); ?></strong></p>
                        <p class="mb-1">Estimated Delivery Date: <strong><?php echo (new DateTime($order['estimated_arrival_datetime']))->format('d/m/Y H:i'); ?></strong></p>

                    </div>

                    <table class="w-full mt-12">
                        <thead>
                            <tr>
                                <th class="border border-[#250C5B] py-2 text-[#250C5B] text-lg">Index</th>
                                <th class="border border-[#250C5B] py-2 text-[#250C5B] text-lg">Item</th>
                                <th class="border border-[#250C5B] py-2 text-[#250C5B] text-lg">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (explode(',', $order['quantities']) as $index => $quantity): ?>
                                <tr>
                                    <td class="border border-[#250C5B] py-2 text-center"><?= $index + 1 ?></td>
                                    <td class="border border-[#250C5B] py-2 text-center"><?= htmlspecialchars(explode(',', $order['item_names'])[$index]) ?></td>
                                    <td class="border border-[#250C5B] py-2 text-center"><?= htmlspecialchars($quantity) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <p class="mt-16">Current Status:
                        <?php switch ($order['status']) {
                            case "order received":
                                echo '<span class="font-semibold text-yellow-500">Order Received</span>';
                                break;
                            case "out for delivery":
                                echo '<span class="font-semibold text-blue-500">Out for Delivery</span>';
                                break;
                            case "delivery arrived":
                                echo '<span class="font-semibold text-green-500">Delivery Arrived</span>';
                                break;
                            case "delivery received":
                                echo '<span class="font-semibold text-gray-500">Delivery Received</span>';
                                break;
                            case "delivery cancelled":
                                echo '<span class="font-semibold text-red-500">Delivery Cancelled</span>';
                                break;
                            default:
                                echo '<span class="font-semibold">' . htmlspecialchars(ucwords($order['status'])) . '</span>';
                                break;
                        }
                        ?>
                    </p>
                    <div class="absolute bottom-4 right-4">
                        <p class="text-xl ">Total Amount: <strong class="text-[#250C5B]"><?php echo number_format($order['total_amount'] * 1000); ?> VND</strong></p>

                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="mt-10">You currently have no ongoing deliveries.</p>
    <?php endif; ?>
</div>
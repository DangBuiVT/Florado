<?php
#print_r($module);
?>

</main>
<footer class="bg-[#250C5B] h-auto pt-6 pb-10">
    <div class="text-white text-center p-4 mt-auto bottom-0 w-full relative text-xs md:text-lg">
        &copy; <?php echo date("Y"); ?> Florado Shop. All rights reserved.
    </div>
    <?php if (!$isAdmin): ?>
        <div class="flex flex-col md:flex-row justify-center items-center gap-4">
            <p class="text-white">Contact us through email: info@florado.com</p>
            <p class="text-white md:ml-10">Follow us on social media:</p>
            <div class="flex justify-center items-center gap-3">
                <iconify-icon icon="mdi:facebook" class="text-white text-2xl md:text-lg"></iconify-icon>
                <iconify-icon icon="mdi:instagram" class="text-white text-2xl md:text-lg"></iconify-icon>
                <iconify-icon icon="mdi:twitter" class="text-white text-2xl md:text-lg"></iconify-icon>
            </div>
        </div>
    <?php endif; ?>
</footer>
</body>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://code.iconify.design/iconify-icon/2.0.0/iconify-icon.min.js"></script>
<script src="../../../public/js/script.js"></script>

</html>
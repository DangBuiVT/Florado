<h1 class="text-4xl text-[#250c5b] font-bold text-center mt-10">Where are we on the map?</h1>

<h3 class="text-xl text-center mt-5"><?= $site['loc_name'] ?></h3>
<div class="relative w-3/4 h-1/2 pt-[56.25%] rounded-3xl mt-10 overflow-hidden">
    <iframe
        id="map-display"
        src="<?= $site['loc_src'] ?>"
        class="absolute top-0 left-0 w-full h-full border-0"
        allowfullscreen
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<div class="flex flex-col lg:grid lg:grid-cols-2 justify-center items-center gap-6 mt-10 mb-20">
    <button type="button" class="site-button bg-[#250c5b] rounded-2xl p-10 text-white text-2xl font-bold min-w-[200px]" data-site-id="1">Ha Noi Site 1</button>
    <button type="button" class="site-button bg-[#250c5b] rounded-2xl p-10 text-white text-2xl font-bold min-w-[200px]" data-site-id="2">Ha Noi Site 2</button>
    <button type="button" class="site-button bg-[#250c5b] rounded-2xl p-10 text-white text-2xl font-bold min-w-[200px]" data-site-id="3">Ho Chi Minh City Site 1</button>
    <button type="button" class="site-button bg-[#250c5b] rounded-2xl p-10 text-white text-2xl font-bold min-w-[200px]" data-site-id="4">Ho Chi Minh City Site 2</button>
</div>
<?php
    # Create GET REQUEST of 'action', if 'action' == 'update_profile', show editable fields
    if (isset($_GET['action']) && $_GET['action'] == 'update_profile') {
        $editable = true;
    } else {
        $editable = false;
    }
?>

<div class="flex flex-col lg:flex-row gap-10 lg:gap-20 justify-center items-center lg:items-start w-full px-10 py-10">
    <?php include __DIR__ . "/profile-card.php"; ?>
    <?php include __DIR__ . "/latest-purchases.php"; ?>
</div>
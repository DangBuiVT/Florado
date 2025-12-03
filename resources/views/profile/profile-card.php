   <?php
    #var_dump($profile);
    ?>
   <?php if (!$editable): ?>
       <div class="md:flex-[2] flex flex-col gap-4 bg-[#250C5B]/25 p-6 rounded-lg shadow-md w-full ">
           <h2 class="text-4xl lg:text-2xl font-bold text-[#250c5b] text-center">Profile Information</h2>
           <div class="w-2/5 h-auto mx-auto rounded-full overflow-hidden">
               <img src="/individual_pj/public/image/blankpfp.png" alt="" class="w-full h-full object-cover">
           </div>
           <div class="flex flex-col gap-5">
               <div class="flex  justify-between">
                   <span class="text-lg font-medium">Name:</span>

                   <span class="md:text-lg lg:text-base text-gray-600"><?php echo htmlspecialchars($profile['first_name']) . ' ' . htmlspecialchars($profile['last_name']); ?></span>

               </div>
               <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
               <div class="flex justify-between">
                   <span class="text-lg font-medium">Email:</span>

                   <span class="md:text-lg lg:text-base text-gray-600"><?php echo htmlspecialchars($profile['email']); ?></span>

               </div>
               <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
               <div class="flex justify-between">
                   <span class="text-lg font-medium">Address:</span>

                   <span class="md:text-lg lg:text-base text-gray-600"><?php echo htmlspecialchars($profile['address'] . ', ' . $profile['ward'] . ', ' . $profile['city']); ?></span>
               </div>
               <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
               <div class="flex justify-between">
                   <span class="text-lg font-medium">Date Joined:</span>
                   <span class="md:text-lg lg:text-base text-gray-600"><?= date('d/m/Y', strtotime($profile['date_joined'])); ?></span>
               </div>
           </div>
           <button type="button" id="edit-profile" class="bg-[#250C5B] text-white font-bold py-2 px-4 mt-10 rounded-lg">Update Profile</button>
       </div>
   <?php else: ?>
       <div class="flex flex-col gap-10 p-6 w-full items-center">
           <h1 class="text-4xl font-bold text-[#250c5b] text-center">Update Profile</h1>
           <form action="index.php?page=profile&action=update_profile" method="POST" id="profile-update-form" class="flex flex-col gap-4 bg-[#250C5B]/25 p-6 rounded-lg shadow-md w-full ">
               <!-- Same layout as the display, but editable -->
               <div class="flex flex-col gap-5">
                   <div class="flex flex-col md:flex-row gap-4 justify-between">
                       <span class="text-lg font-medium self-center mr-auto">Name:</span>
                       <input type="text" name="first_name" value="<?php echo htmlspecialchars($profile['first_name']); ?>" class="border border-gray-300 p-2 rounded-md">
                       <input type="text" name="last_name" value="<?php echo htmlspecialchars($profile['last_name']); ?>" class="border border-gray-300 p-2 rounded-md">
                   </div>
                   <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
                   <div class="flex flex-col md:flex-row gap-4 justify-between">
                       <span class="text-lg font-medium self-center">Email:</span>
                       <input type="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>" class="border border-gray-300 p-2 rounded-md w-full md:w-1/2">
                   </div>
                   <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
                   <div class="flex flex-col md:flex-row gap-4 justify-between">
                       <span class="text-lg font-medium self-center mr-auto">Address:</span>
                       <select name="city" id="city-update" class="border border-gray-300 p-2 rounded-md">
                           <?php if ($profile['city_id'] == 12) { ?>
                               <option value="12" selected>Ha Noi</option>
                               <option value="15">Ho Chi Minh City</option>
                           <?php } else { ?>
                               <option value="15" selected>Ho Chi Minh City</option>
                               <option value="12">Ha Noi</option>
                           <?php } ?>
                       </select>
                       <select name="ward" id="ward-update" class="border border-gray-300 p-2 rounded-md">
                           <option value="<?= htmlspecialchars($profile['ward_id']); ?>" selected><?= htmlspecialchars($profile['ward']); ?></option>
                       </select>
                       <input type="text" name="address" value="<?php echo htmlspecialchars($profile['address']); ?>" class="border border-gray-300 p-2 rounded-md">
                   </div>
                   <div class="horizontal-line bg-[#250C5B] h-[1px] w-full"></div>
                   <div class="flex justify-between">
                       <span class="text-lg font-medium">Date Joined:</span>
                       <span class="md:text-lg lg:text-base text-gray-600"><?= date('d/m/Y', strtotime($profile['date_joined'])); ?></span>
                   </div>
                   <div id="password-verify-for-update" class="mt-4 flex flex-col md:flex-row justify-center items-center gap-4">
                       <label for="current_password" class="text-lg font-medium">Enter current password to verify:</label>
                       <input type="password" name="current_password" id="current_password" class="border border-gray-300 p-2 rounded-md">
                   </div>
               </div>


               <button type="submit" id="save-profile" class="bg-[#250C5B] text-white font-bold py-2 px-4 mt-10 rounded-lg">Save Changes</button>
           </form>
       </div>
   <?php endif; ?>
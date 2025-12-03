<div class="relative my-20 w-full h-full flex flex-col justify-center items-center flex-grow">
    <form action="" method="POST" id="signupForm" class="relative my-5 w-2/3 h-1/2 flex flex-col justify-center items-center gap-4 p-6 border-[3px] border-[#250c5b] rounded-2xl shadow-md shadow-black/50">

        <h1 class="mb-5 text-4xl font-bold">Register</h1>

        <!-- First + Last Name -->
        <div class="flex flex-col md:flex-row justify-center items-center w-full gap-4">
            <div class="flex flex-col w-full md:w-1/2">
                <label for="first-name" class="mb-1 text-lg min-w-[100px]">First Name:</label>
                <input type="text" id="first-name" name="first-name" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg focus:outline-none">
            </div>
            <div class="flex flex-col w-full md:w-1/2">
                <label for="last-name" class="mb-1 text-lg min-w-[100px]">Last Name:</label>
                <input type="text" id="last-name" name="last-name" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg focus:outline-none">
            </div>
        </div>

        <!-- Email -->
        <div class="flex flex-col w-full">
            <label for="email-address" class="mb-1 text-lg min-w-[100px]">Email:</label>
            <input type="email" id="email-address" name="email" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg focus:outline-none">
        </div>

        <!-- Address -->
        <div class="flex flex-col md:flex-row w-full gap-2">
            <div class="flex flex-col w-full md:w-1/4">
                <label for="city" class="mb-1 text-lg min-w-[100px]">City:</label>
                <select name="city" id="city" class="w-full p-2 rounded-md bg-[#f0f0f0] text-lg md:text-base border-2 border-[#250c5b] focus:outline-none">
                    <option value="" disabled selected>Choose a city</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?php echo $city['cityid']; ?>"><?php echo $city['city_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col w-full md:w-1/4">
                <label for="ward" class="mb-1 text-lg min-w-[100px]">Ward/Commune:</label>
                <select name="ward" id="ward" class="w-full p-2 rounded-md bg-[#f0f0f0] text-lg md:text-base border-2 border-[#250c5b] focus:outline-none">
                    <option value="" disabled selected>Choose a ward/commune</option>
                    <?php foreach ($wards as $ward): ?>
                        <option value="<?php echo $ward['ward_id']; ?>"><?php echo $ward['ward_name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col w-full md:w-1/2">
                <label for="address" class="mb-1 text-lg min-w-[100px]">Detailed address:</label>
                <input type="text" id="address" name="address" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg md:text-base focus:outline-none">
            </div>
        </div>

        <!-- Password + Confirm -->
        <div class="flex flex-col md:flex-row justify-center items-center w-full gap-4">
            <div class="flex flex-col w-full md:w-1/2">
                <label for="user-password" class="mb-1 text-lg min-w-[100px]">Password:</label>
                <input type="password" id="user-password" name="password" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg focus:outline-none">
            </div>
            <div class="flex flex-col w-full md:w-1/2">
                <label for="confirm-password" class="mb-1 text-lg min-w-[100px]">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" class="w-full p-2 rounded-md bg-[#f0f0f0] border-2 border-[#250c5b] text-lg focus:outline-none">
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="mt-4 px-6 py-2 font-bold text-white text-xl bg-[#250c5b] rounded-full">
            Sign Up
        </button>

        <!-- <?php /* if (!empty($success)): */ ?>
            <div class="flex flex-col md:flex-row justify-center items-center gap-3 font-bold text-lg my-2 xl:absolute xl:bottom-4 xl:right-6">
                <div class="text-green-600 p-2">
                    <?php #echo "Sign up successfully!"; 
                    ?>
                </div>
                <button type="button" class="bg-green-600 text-white rounded-lg p-2" id="home-button-reg">Home</button>
            </div>
            
        <?php #endif; 
        ?>

        
        <?php #foreach ($errs as $err): 
        ?>
            <?php #if (!empty($err)): 
            ?>
                <div class="text-red-600 rounded-md text-md flex flex-col justify-center items-center">
                    <?php #echo $err; 
                    ?>
                </div>
            <?php #endif; 
            ?>
        <?php #endforeach; 
        ?> -->

        <div class="flex flex-col gap-3" id="messages"></div>

    </form>

    <a href="../../shop/auth/login"
        class="font-bold text-[#250c5b] no-underline">
        Already have an account?
    </a>


</div>
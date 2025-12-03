<div class="relative my-20 w-full h-full flex flex-col justify-center items-center flex-grow">
    <form method="POST" id="loginForm" class="relative my-5 w-full md:w-2/3 h-1/2 flex flex-col justify-center items-center gap-4 p-6 md:border-[3px] md:border-[#250c5b] md:rounded-2xl md:shadow-md md:shadow-black/50">

        <h1 class="mb-5 text-4xl font-bold">Login</h1>

        <div class="flex flex-col md:flex-row items-center w-full ">
            <label for="email-address" class="flex-1 text-lg">Email:</label>
            <input
                type="email"
                id="email-address"
                name="email"
                class="flex-[3] bg-white rounded-md p-2 text-lg border-2 border-[#250c5b] focus:outline-none">
        </div>

        <div class="flex flex-col md:flex-row  items-center w-full">
            <label for="user-password" class="flex-1 text-lg">Password:</label>
            <input
                type="password"
                id="user-password"
                name="password"
                class="flex-[3] bg-white rounded-md p-2 text-lg border-2 border-[#250c5b] focus:outline-none">
        </div>

        <div class="flex items-center w-full justify-center gap-5">
            <input type="checkbox" id="remember-me" name="remember_me" class="accent-[#250c5b]">
            <label for="remember-me" class="text-lg">Remember Me</label>
        </div>

        <button type="submit" class="mt-4 px-6 py-2 font-bold text-white text-xl bg-[#250c5b] rounded-full">
            Log In
        </button>

        <div class="flex flex-col gap-3" id="login-messages"></div>

    </form>
    <a href="../../shop/auth/signup"
        class="font-bold text-[#250c5b] no-underline">
        Don't have an account?
    </a>
</div>
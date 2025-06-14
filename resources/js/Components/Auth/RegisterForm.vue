<template>
    <div class="flex items-center justify-center flex-col gap-6">
        <div class="flex flex-col text-center justify-center px-4 md:px-6">
            <h1 class="text-[34px] md:text-[47px] leading-tight tracking-tight font-bold">Sign up to</h1>
            <h1 class="text-[34px] md:text-[47px] leading-tight tracking-tight font-bold">start listening</h1>
        </div>
        <form class="flex flex-col gap-4 w-full py-4">
            <div class="flex flex-col items-start w-full gap-1">
                <label class="text-sm font-semibold">Full name</label>
                <input class="border border-gray-500 rounded-sm w-full py-2 px-2" type="text" placeholder="Enter you name"/>
            </div>
            <div class="flex flex-col items-start w-full gap-1">
                <label class="text-sm font-semibold">Email address</label>
                <input class="border border-gray-500 rounded-sm w-full py-2 px-2" type="text" placeholder="name@domain.com"/>
            </div>
            <div class="flex flex-col items-start w-full gap-1">
                <label class="text-sm font-semibold">Password</label>
                <input class="border border-gray-500 rounded-sm w-full py-2 px-2" type="password"/>
            </div>
            <!-- <div class="flex flex-col items-start w-full gap-1">
                <label class="text-sm font-semibold">Password confirm</label>
                <input class="border border-gray-500 rounded-sm w-full py-2 px-2" type="password"/>
            </div> -->
            <button 
                type="submit"
                class="bg-green-500 px-16 py-2 text-black font-bold rounded-full w-full hover:cursor-pointer"
            >   
                Register
            </button>
        </form>
        <div class="flex gap-1 text-md md:text-md">
            <span class="text-gray-500">Already have an account?</span>
            <Link :href="route('login')" class="underline">Login here.</Link>
        </div>
    </div>
</template>
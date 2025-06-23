<script setup>
import Navbar from '../Components/Navbar.vue';
import Sidebar from '../Components/Sidebar.vue';
</script>
<template>
    <div class="flex flex-col w-screen h-screen bg-gradient-to-b from-black to-neutral-950 text-white overflow-x-auto py-2 gap-2">
        <header>
            <Navbar />
        </header>
        <main class="flex-1 flex gap-2 px-2">
            <Sidebar />
            <div class="relative flex-1 bg-gradient-to-b from-[#5a4354] to-neutral-900 rounded-md overflow-hidden">
                <slot />
            </div>
        </main>
        <div class="flex px-2 py-[24px] text-black">
            <p>1</p>
        </div>
    </div>
</template>
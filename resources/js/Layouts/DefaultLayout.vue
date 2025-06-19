<script setup>
import Navbar from '../Components/Navbar.vue';
</script>
<template>
    <div class="flex flex-col w-screen h-screen bg-gradient-to-b from-black to-neutral-950 text-white overflow-x-auto">
        <header>
            <Navbar />      
        </header>
        <main class="flex-1">
            <slot />
        </main>
    </div>
</template>
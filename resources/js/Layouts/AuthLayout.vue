<script setup>
import Logo from '../Components/Auth/Logo.vue'
import Footer from '../Components/Footer.vue'

</script>
<template>
    <div class="h-screen w-screen bg-neutral-950 flex items-center flex-col overflow-y-auto py-4">
        <main class="flex flex-col items-center justify-center text-white gap-4 h-full py-4">
            <Logo />
            <slot />
        </main>
        <Footer />
    </div>
</template>
<script setup>
</script>
<template>
    <div>
        <header>
            <nav>
                <Link :href="route('home')">Home</Link>
                <Link :href="route('about')">About</Link>
            </nav>
        </header>
        <main>
            <slot />
        </main>
    </div>
</template>
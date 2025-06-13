<script setup>
</script>
<template>
    <div>
        <header>
            <nav>
                <Link :href="route('home')">Home</Link>
            </nav>
        </header>
        <main>
            <slot />
        </main>
    </div>
</template>
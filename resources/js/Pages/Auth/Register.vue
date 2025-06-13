<script setup>
import AuthLayout from "../../Layouts/AuthLayout.vue"

defineOptions({ layout: AuthLayout });
</script>
<template>
    <Head :title="`${$page.component.replace(/^Auth\//i, '').toLowerCase()}`"/>
    <div>
        <h1>Welcome to registration</h1>
    </div>
</template>
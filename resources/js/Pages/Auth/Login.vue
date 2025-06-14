<script setup>
import AuthLayout from "../../Layouts/AuthLayout.vue"
defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head :title="`${$page.component.replace(/^Auth\//i, '').toLowerCase()}`"/>
    <h1>Welcome to Login Page</h1>
</template>
<script setup>
import AuthLayout from "../../Layouts/AuthLayout.vue"

defineOptions({ layout: AuthLayout });
</script>
<template>
    <Head :title="`${$page.component}`"/>
    <div>
        <h1>Welcome to registration</h1>
    </div>
</template>
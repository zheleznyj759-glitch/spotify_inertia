<script setup>
import AuthLayout from "../../Layouts/AuthLayout.vue"
import LoginForm from "../../Components/Auth/LoginForm.vue"
defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head :title="`${$page.component.replace(/^Auth\//i, '')}`"/>
    <LoginForm />
</template>
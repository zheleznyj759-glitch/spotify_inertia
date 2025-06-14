<script setup>
import AuthLayout from "../../Layouts/AuthLayout.vue"
import RegisterForm from "../../Components/Auth/RegisterForm.vue"
defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head :title="`${$page.component.replace(/^Auth\//i, '').toLowerCase()}`"/>
    <RegisterForm />
</template>
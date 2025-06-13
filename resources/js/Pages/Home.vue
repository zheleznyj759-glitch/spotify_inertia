<script setup>
import SampleLayout from "../Layouts/SampleLayout.vue"

defineOptions({ layout: SampleLayout });
</script>
<template>
    <Head :title="`${$page.component}`"/>
    <div>
        <h1 class="text-red-600">Welcome to Home {{ $page.props.auth.user }}</h1>
    </div>
</template>
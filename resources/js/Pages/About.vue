<script setup>
import SampleLayout2 from "../Layouts/SampleLayout2.vue"
defineProps({
    user: String,
});

defineOptions({
    layout: SampleLayout2
});

</script>
<template>
    <div>
        <h1 class="text-red-600">Welcome to About {{ user }}</h1>
    </div>
</template>
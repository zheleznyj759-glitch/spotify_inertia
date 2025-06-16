<script setup>
const model = defineModel({
    type: null,
    required: true,
});
defineProps({
    name: {
        type: String,
        required: true,
    },
    type: {
        type: String,
        default: 'text',
    },
    message: String,
});
</script>
<template>
    <div class="flex flex-col items-start w-full gap-1">
        <label class="text-sm font-semibold">{{ name }}</label>
        <input 
            :class="`border rounded-sm w-full py-2 px-2 ${message ? 'border-red-400' : 'border-gray-500'}`"
            :type="type"
            :placeholder="`Enter your ${name.toLowerCase()}`"
            v-model="model"
        />
        <p class="text-xs text-red-400">{{ message }}</p>
    </div>
</template>
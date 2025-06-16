<script setup>
import { useForm } from '@inertiajs/vue3'
import TextInput from '../TextInput.vue';
const form = useForm({
    email: null,
    password: null,
});

const submit = () => {
    form.post("/login", {
        onError: () => form.reset("password"),
    });
}
</script>
<template>
    <div class="flex items-center justify-center flex-col gap-6">
        <div class="flex flex-col text-center justify-center px-4 md:px-6">
            <h1 class="text-[28px] md:text-[42px] leading-tight tracking-tight font-bold">Log in to Spotify</h1>
        </div>
        <form 
            class="flex flex-col gap-4 w-full py-4"
            @submit.prevent="submit"
        >
            <TextInput name="Email address" v-model="form.email" :message="form.errors.email"/>
            <TextInput name="Password" v-model="form.password" :message="form.errors.password" type="password"/>
            <button 
                class="bg-green-500 px-16 py-2 text-black font-bold rounded-full w-full"
                :disabled="form.processing"
            >     
                Sign in
            </button>
        </form>
        <div class="flex gap-1 text-md md:text-md">
            <span class="text-gray-500">Don't have an account?</span>
            <Link :href="route('register')" class="underline">Sign up here</Link>
        </div>
    </div>
</template>
<script setup>
import { useForm } from '@inertiajs/vue3'
import TextInput from '../TextInput.vue';
const form = useForm({
    name: null,
    email: null,
    password: null,
});

const submit = () => {
    form.post("/register", {
        onError: () => form.reset("password"),
    });
}

</script>
<template>
    <div class="flex items-center justify-center flex-col gap-6">
        <div class="flex flex-col text-center justify-center px-4 md:px-6">
            <h1 class="text-[34px] md:text-[47px] leading-tight tracking-tight font-bold">Sign up to</h1>
            <h1 class="text-[34px] md:text-[47px] leading-tight tracking-tight font-bold">start listening</h1>
        </div>
        <form
            class="flex flex-col gap-4 w-full py-4"
            @submit.prevent="submit"
        >
            <TextInput name="Full name" v-model="form.name" :message="form.errors.name"/>
            <TextInput name="Email address" v-model="form.email" :message="form.errors.email"/>
            <TextInput name="Password" v-model="form.password" :message="form.errors.password" type="password"/>
            <!-- <div class="flex flex-col items-start w-full gap-1">
                <label class="text-sm font-semibold">Password confirm</label>
                <input class="border border-gray-500 rounded-sm w-full py-2 px-2" type="password"/>
            </div> -->
            <button 
                class="bg-green-500 px-16 py-2 text-black font-bold rounded-full w-full"
                :disabled="form.processing"
            >   
                Register
            </button>
        </form>
        <div class="flex gap-1 text-md md:text-md">
            <span class="text-gray-500">Already have an account?</span>
            <Link :href="route('login')" class="underline">Login here</Link>
        </div>
    </div>
</template>
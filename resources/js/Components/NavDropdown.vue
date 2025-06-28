<script setup>
import { Link } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted } from 'vue'

const isOpen = ref(false)

const toggleDropdown = () => {
    isOpen.value = !isOpen.value
}

const closeDropdown = () => {
    isOpen.value = false
}

const handleEscape = (event) => {
    if (event.key === 'Escape') {
        closeDropdown()
    }
}

onMounted(() => {
    document.addEventListener('keydown', handleEscape)
})

onUnmounted(() => {
    document.removeEventListener('keydown', handleEscape)
})

</script>
<template>
    <div class="h-12 w-12 bg-neutral-800 rounded-full p-2 hover:cursor-pointer shadow-xl">
        <span
        class="h-full w-full rounded-full text-green-950 bg-green-400 font-bold flex items-center justify-center"
        @click="toggleDropdown"
        >
        <p class="pb-[3px]">{{ $page.props.auth.user.name[0] }}</p>
        </span>
        <!-- <img src="https://avatars.githubusercontent.com/u/61530799?v=4" class="rounded-full" @click="toggleDropdown" /> -->
        <div class="relative py-2">
            <div
                v-if="isOpen"
                class="absolute right-[-6px] mt-2 w-50 bg-neutral-800 text-white rounded-sm z-50 px-1"
                :style="{ boxShadow: '-1px 7px 15px rgba(0,0,0,0.75)' }"
            >

                <div class="py-2">
                    <Link href="/profile"
                        class="block px-4 py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors">
                        Profile
                    </Link>

                    <a href="#"
                        class="flex items-center justify-between px-4 py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors">
                        <span>Upgrade to Premium</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <a href="#"
                        class="flex items-center justify-between px-4 py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors">
                        <span>Support</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <a href="#"
                        class="flex items-center justify-between px-4 py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors">
                        <span>Download</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <a href="#"
                        class="block px-4 py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors">
                        Settings
                    </a>

                    <div class="border-t border-neutral-600 my-2"></div>

                    <Link class="block px-4 w-full hover:cursor-pointer text-start py-[10px] font-semibold text-sm hover:bg-neutral-700 transition-colors"
                        :href="route('logout')"
                        method="post"
                    >
                        Log out
                    </Link>
                </div>
            </div>

            <div v-if="isOpen" @click="closeDropdown" class="fixed inset-0 z-40"></div>
        </div>
    </div>
</template>
<script setup>
import { ref, computed } from 'vue'

const track = ref({
    title: 'Multo',
    artist: 'Cup of Joe',
    src: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
    cover: 'https://scontent.fmnl17-2.fna.fbcdn.net/v/t51.75761-15/503343452_18516327553054369_5569320150081154990_n.jpg?stp=dst-jpegr_tt6&_nc_cat=111&ccb=1-7&_nc_sid=127cfc&_nc_eui2=AeHToPMKwQfmKlAB2Z78jJW2s4kx77LJ786ziTHvssnvztTlxfvgCr8toc1KQ4LQFk7-CrUzIa8Ow_m3OhJIEHey&_nc_ohc=Bj9Gm9C9jHgQ7kNvwHry1H_&_nc_oc=AdlfP2PvqH41-F0QdT12ga6pfGp-JdCn4InfZhYqUm6FqwxRL3fksvfA-VpZCUwJ5cM&_nc_zt=23&se=-1&_nc_ht=scontent.fmnl17-2.fna&_nc_gid=mHKAHSQXUEsFcd6qSr4M7w&oh=00_AfN9x1aGTfOCB2mrjwhrW3AVMwCSKrsm9bBZw5XAwEjpnQ&oe=68608AF2'
})

const audioRef = ref(null)
const isPlaying = ref(false)
const currentTime = ref(0)
const duration = ref(0)
const volume = ref(1)

const seek = () => {
    audioRef.value.currentTime = currentTime.value
}

const progressStyle = computed(() => {
    const percent = duration.value ? (currentTime.value / duration.value) * 100 : 0
    return {
        background: `linear-gradient(to right, white ${percent}%, #444 ${percent}%)`
    }
})

const volumeStyle = computed(() => {
    const percent = volume.value * 100
    return {
        background: `linear-gradient(to right, white ${percent}%, #444 ${percent}%)`
    }
})

const togglePlay = () => {
    if (!audioRef.value) return
    isPlaying.value ? audioRef.value.pause() : audioRef.value.play()
    isPlaying.value = !isPlaying.value
}

const updateTime = () => {
    if (audioRef.value) currentTime.value = audioRef.value.currentTime
}

const loadedMeta = () => {
    if (audioRef.value) duration.value = audioRef.value.duration
}

const updateVolume = () => {
    if (audioRef.value) audioRef.value.volume = volume.value
}

const onEnd = () => {
    isPlaying.value = false
}

const formatTime = (sec) => {
    const m = Math.floor(sec / 60)
    const s = Math.floor(sec % 60).toString().padStart(2, '0')
    return `${m}:${s}`
}

const next = () => { }
const prev = () => { }
const shuffle = () => { }
const repeat = () => { }
</script>

<template>
    <div class="flex items-center justify-between w-full text-white shadow-md px-2 py-2">
        <div class="flex items-center gap-4 min-w-[300px]">
            <img :src="track.cover" class="w-14 h-14 rounded object-cover" />
            <div class="pr-2">
                <h4 class="font-semibold text-sm">{{ track.title }}</h4>
                <p class="text-xs text-gray-400">{{ track.artist }}</p>
            </div>
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-4" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8"></path><path d="M11.75 8a.75.75 0 0 1-.75.75H8.75V11a.75.75 0 0 1-1.5 0V8.75H5a.75.75 0 0 1 0-1.5h2.25V5a.75.75 0 0 1 1.5 0v2.25H11a.75.75 0 0 1 .75.75"></path></svg>
        </div>
        <div class="flex flex-col items-center gap-2 w-1/2">
            <div class="flex items-center gap-6">
                <button @click="shuffle" class="text-gray-400">
                    <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-4"
                        fill="#a3a3a3" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M13.151.922a.75.75 0 1 0-1.06 1.06L13.109 3H11.16a3.75 3.75 0 0 0-2.873 1.34l-6.173 7.356A2.25 2.25 0 0 1 .39 12.5H0V14h.391a3.75 3.75 0 0 0 2.873-1.34l6.173-7.356a2.25 2.25 0 0 1 1.724-.804h1.947l-1.017 1.018a.75.75 0 0 0 1.06 1.06L15.98 3.75zM.391 3.5H0V2h.391c1.109 0 2.16.49 2.873 1.34L4.89 5.277l-.979 1.167-1.796-2.14A2.25 2.25 0 0 0 .39 3.5z">
                        </path>
                        <path
                            d="m7.5 10.723.98-1.167.957 1.14a2.25 2.25 0 0 0 1.724.804h1.947l-1.017-1.018a.75.75 0 1 1 1.06-1.06l2.829 2.828-2.829 2.828a.75.75 0 1 1-1.06-1.06L13.109 13H11.16a3.75 3.75 0 0 1-2.873-1.34l-.787-.938z">
                        </path>
                    </svg>
                </button>
                <button @click="prev">
                    <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-4"
                        fill="#a3a3a3" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M3.3 1a.7.7 0 0 1 .7.7v5.15l9.95-5.744a.7.7 0 0 1 1.05.606v12.575a.7.7 0 0 1-1.05.607L4 9.149V14.3a.7.7 0 0 1-.7.7H1.7a.7.7 0 0 1-.7-.7V1.7a.7.7 0 0 1 .7-.7z">
                        </path>
                    </svg>
                </button>
                <button @click="togglePlay"
                    class="text-xl h-8 w-8 flex items-center justify-center rounded-full bg-white hover:cursor-pointer">
                    <svg v-if="isPlaying" data-encore-id="icon" role="img" aria-hidden="true"
                        class="e-9960-icon e-9960-baseline h-4" fill="black" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M2.7 1a.7.7 0 0 0-.7.7v12.6a.7.7 0 0 0 .7.7h2.6a.7.7 0 0 0 .7-.7V1.7a.7.7 0 0 0-.7-.7zm8 0a.7.7 0 0 0-.7.7v12.6a.7.7 0 0 0 .7.7h2.6a.7.7 0 0 0 .7-.7V1.7a.7.7 0 0 0-.7-.7z">
                        </path>
                    </svg>
                    <svg v-else data-encore-id="icon" role="img" aria-hidden="true"
                        class="e-9960-icon e-9960-baseline h-4" fill="black" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M3 1.713a.7.7 0 0 1 1.05-.607l10.89 6.288a.7.7 0 0 1 0 1.212L4.05 14.894A.7.7 0 0 1 3 14.288z">
                        </path>
                    </svg>
                </button>
                <button @click="next">
                    <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-4"
                        fill="#a3a3a3" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M12.7 1a.7.7 0 0 0-.7.7v5.15L2.05 1.107A.7.7 0 0 0 1 1.712v12.575a.7.7 0 0 0 1.05.607L12 9.149V14.3a.7.7 0 0 0 .7.7h1.6a.7.7 0 0 0 .7-.7V1.7a.7.7 0 0 0-.7-.7z">
                        </path>
                    </svg>
                </button>
                <button @click="repeat" class="text-gray-400">
                    <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-4"
                        fill="#a3a3a3" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);">
                        <path
                            d="M0 4.75A3.75 3.75 0 0 1 3.75 1h8.5A3.75 3.75 0 0 1 16 4.75v5a3.75 3.75 0 0 1-3.75 3.75H9.81l1.018 1.018a.75.75 0 1 1-1.06 1.06L6.939 12.75l2.829-2.828a.75.75 0 1 1 1.06 1.06L9.811 12h2.439a2.25 2.25 0 0 0 2.25-2.25v-5a2.25 2.25 0 0 0-2.25-2.25h-8.5A2.25 2.25 0 0 0 1.5 4.75v5A2.25 2.25 0 0 0 3.75 12H5v1.5H3.75A3.75 3.75 0 0 1 0 9.75z">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="flex items-center gap-2 text-xs text-gray-400 w-full justify-center">
                <span class="w-10 text-right">{{ formatTime(currentTime) }}</span>
                <input type="range" class="player-progress" min="0" :max="duration" step="0.1" v-model="currentTime"
                    @input="seek" :style="progressStyle" />
                <span class="w-10">{{ formatTime(duration) }}</span>
            </div>
        </div>

        <div class="flex items-center gap-4 max-w-[300px]">
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-6" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M11.196 8 6 5v6z"></path><path d="M15.002 1.75A1.75 1.75 0 0 0 13.252 0h-10.5a1.75 1.75 0 0 0-1.75 1.75v12.5c0 .966.783 1.75 1.75 1.75h10.5a1.75 1.75 0 0 0 1.75-1.75zm-1.75-.25a.25.25 0 0 1 .25.25v12.5a.25.25 0 0 1-.25.25h-10.5a.25.25 0 0 1-.25-.25V1.75a.25.25 0 0 1 .25-.25z"></path></svg>
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-6" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M13.426 2.574a2.831 2.831 0 0 0-4.797 1.55l3.247 3.247a2.831 2.831 0 0 0 1.55-4.797M10.5 8.118l-2.619-2.62L4.74 9.075 2.065 12.12a1.287 1.287 0 0 0 1.816 1.816l3.06-2.688 3.56-3.129zM7.12 4.094a4.331 4.331 0 1 1 4.786 4.786l-3.974 3.493-3.06 2.689a2.787 2.787 0 0 1-3.933-3.933l2.676-3.045z"></path></svg>
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-6" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M15 15H1v-1.5h14zm0-4.5H1V9h14zm-14-7A2.5 2.5 0 0 1 3.5 1h9a2.5 2.5 0 0 1 0 5h-9A2.5 2.5 0 0 1 1 3.5m2.5-1a1 1 0 0 0 0 2h9a1 1 0 1 0 0-2z"></path></svg>
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-6" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M6 2.75C6 1.784 6.784 1 7.75 1h6.5c.966 0 1.75.784 1.75 1.75v10.5A1.75 1.75 0 0 1 14.25 15h-6.5A1.75 1.75 0 0 1 6 13.25zm1.75-.25a.25.25 0 0 0-.25.25v10.5c0 .138.112.25.25.25h6.5a.25.25 0 0 0 .25-.25V2.75a.25.25 0 0 0-.25-.25zm-6 0a.25.25 0 0 0-.25.25v6.5c0 .138.112.25.25.25H4V11H1.75A1.75 1.75 0 0 1 0 9.25v-6.5C0 1.784.784 1 1.75 1H4v1.5zM4 15H2v-1.5h2z"></path><path d="M13 10a2 2 0 1 1-4 0 2 2 0 0 1 4 0m-1-5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"></path></svg>
            <div class="flex items-center gap-2">
                <span>
                    <svg data-encore-id="icon" role="presentation" aria-label="Volume medium" aria-hidden="false"
                        class="e-9960-icon e-9960-baseline h-4" fill="#a3a3a3" id="volume-icon" viewBox="0 0 16 16"
                        style="--encore-icon-height: var(--encore-graphic-size-informative-smaller); --encore-icon-width: var(--encore-graphic-size-informative-smaller);">
                        <path
                            d="M9.741.85a.75.75 0 0 1 .375.65v13a.75.75 0 0 1-1.125.65l-6.925-4a3.64 3.64 0 0 1-1.33-4.967 3.64 3.64 0 0 1 1.33-1.332l6.925-4a.75.75 0 0 1 .75 0zm-6.924 5.3a2.14 2.14 0 0 0 0 3.7l5.8 3.35V2.8zm8.683 6.087a4.502 4.502 0 0 0 0-8.474v1.65a3 3 0 0 1 0 5.175z">
                        </path>
                    </svg>
                </span>
                <input type="range" min="0" max="1" step="0.01" v-model="volume" @input="updateVolume"
                class="volume-slider w-full" :style="volumeStyle"
                />
            </div>
            <svg data-encore-id="icon" role="img" aria-hidden="true" class="e-9960-icon e-9960-baseline h-6" fill="#a3a3a3" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M16 2.45c0-.8-.65-1.45-1.45-1.45H1.45C.65 1 0 1.65 0 2.45v11.1C0 14.35.65 15 1.45 15h5.557v-1.5H1.5v-11h13V7H16z"></path><path d="M15.25 9.007a.75.75 0 0 1 .75.75v4.493a.75.75 0 0 1-.75.75H9.325a.75.75 0 0 1-.75-.75V9.757a.75.75 0 0 1 .75-.75z"></path></svg>
            <svg class="h-6" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.25 3C0.25 2.0335 1.0335 1.25 2 1.25H5.375V2.75H2C1.86193 2.75 1.75 2.86193 1.75 3V5.42857H0.25V3ZM14 2.75H10.625V1.25H14C14.9665 1.25 15.75 2.0335 15.75 3V5.42857H14.25V3C14.25 2.86193 14.1381 2.75 14 2.75ZM1.75 10.5714V13C1.75 13.1381 1.86193 13.25 2 13.25H5.375V14.75H2C1.0335 14.75 0.25 13.9665 0.25 13V10.5714H1.75ZM14.25 13V10.5714H15.75V13C15.75 13.9665 14.9665 14.75 14 14.75H10.625V13.25H14C14.1381 13.25 14.25 13.1381 14.25 13Z" fill="#a3a3a3"></path></svg>
        </div>

        <audio ref="audioRef" :src="track.src" preload="auto" @timeupdate="updateTime" @loadedmetadata="loadedMeta"
            @ended="onEnd" />
    </div>
</template>

<style scoped>
.player-progress {
    -webkit-appearance: none;
    appearance: none;
    width: 67%;
    height: 4px;
    border-radius: 9999px;
    cursor: pointer;
    background: #444;
    outline: none;
    transition: background 0.2s linear;
}

.player-progress::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 0;
    height: 0;
    background: transparent;
    border: none;
}

.player-progress::-moz-range-thumb {
    width: 0;
    height: 0;
    background: transparent;
    border: none;
}

.player-progress::-moz-range-track {
    background: #444;
    height: 4px;
    border-radius: 9999px;
}

.player-progress::-moz-range-progress {
    background: white;
    height: 4px;
    border-radius: 9999px;
}

.volume-slider {
    -webkit-appearance: none;
    appearance: none;
    width: 100%;
    height: 4px;
    border-radius: 9999px;
    cursor: pointer;
    outline: none;
    background: #444;
}

.volume-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 0;
    height: 0;
    background: transparent;
    border: none;
}

.volume-slider::-moz-range-thumb {
    width: 0;
    height: 0;
    background: transparent;
    border: none;
}

.volume-slider::-moz-range-track {
    background: #444;
    height: 4px;
    border-radius: 9999px;
}

.volume-slider::-moz-range-progress {
    background: white;
    height: 4px;
    border-radius: 9999px;
}
</style>
<template>
    <div class="flex flex-col h-full w-70 bg-gradient-to-b from-neutral-950 to-neutral-900 rounded-md px-[7px] py-3 gap-6 tracking-tight">
        <div class="flex items-center justify-between px-2 pb-4">
            <h1 class="font-bold text-md pl-1">Your Library</h1>
            <div class="h-9 w-9 flex items-center justify-center rounded-full bg-neutral-900 hover:bg-neutral-800 cursor-pointer transition-colors duration-200">
                <svg data-encore-id="icon" role="img" aria-hidden="true" fill="gray" class="e-9960-icon e-9960-baseline gPxvvwdrTY6FbTx3mvl1 h-4" viewBox="0 0 16 16" style="--encore-icon-height: var(--encore-graphic-size-decorative-smaller); --encore-icon-width: var(--encore-graphic-size-decorative-smaller);"><path d="M15.25 8a.75.75 0 0 1-.75.75H8.75v5.75a.75.75 0 0 1-1.5 0V8.75H1.5a.75.75 0 0 1 0-1.5h5.75V1.5a.75.75 0 0 1 1.5 0v5.75h5.75a.75.75 0 0 1 .75.75"></path></svg>
            </div>
        </div>
        <div class="flex flex-col px-5 py-4 gap-[6px] justify-start rounded-lg bg-gradient-to-b from-neutral-900 to-neutral-800">
            <span class="font-bold text-md">Create your first playlist</span>
            <span class="font-semibold text-sm">It's easy, we'll help you</span>
            <button class="bg-white text-neutral-800 w-auto self-start px-4 py-[5px] rounded-full text-sm font-bold mt-4">
                Create Playlist
            </button>
        </div>
        <div class="flex flex-col p-4 gap-2 justify-start rounded-lg bg-gradient-to-b from-neutral-900 to-neutral-800">
            <span class="font-bold text-md">Let's find some podcasts to follow</span>
            <span class="font-semibold text-sm">We'll keep you updated on new episodes</span>
            <button class="bg-white text-neutral-800 w-auto self-start px-4 py-[5px] rounded-full text-sm font-bold mt-4">
                Browse podcasts
            </button>
        </div>
    </div>
</template>
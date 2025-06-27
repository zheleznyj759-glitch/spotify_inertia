<template>
    <Head :title="`${$page.component}`"/>
    <div class="flex items-center justify-center h-full w-full">
        <div class="flex flex-col w-full h-full py-4 px-10 gap-5">
            <nav class="flex items-center gap-2">
                <button class="px-[12px] py-[6px] bg-white text-sm font-semibold text-neutral-800 rounded-full flex items-center justify-center">All</button>
                <button class="px-[12px] py-[6px] bg-white/10 text-sm font-semibold rounded-full flex items-center justify-center">Music</button>
                <button class="px-[12px] py-[6px] bg-white/10 text-sm font-semibold rounded-full flex items-center justify-center">Podcasts</button>
            </nav>
            <div class="flex gap-2 w-full pb-10">
                <div class="flex items-center gap-2 bg-white/10 w-[320px] min-w-[320px] rounded-sm">
                    <img src="https://i.scdn.co/image/ab67706f00000002ab3b66c3800adb9def840a8d" class="h-12 rounded-sm"/>
                    <span class="font-semibold text-sm">チルブレンド:いつものカフェ</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 w-[320px] min-w-[320px] rounded-sm">
                    <img src="https://i.scdn.co/image/ab67706f00000002df62a6a80fad7b6ea2665542" class="h-12 rounded-sm"/>
                    <span class="font-semibold text-sm">ジャズブリュー:いつものカフェ</span>
                </div>
            </div>
            <div class="flex flex-col justify-center gap-4">
                <span class="font-spotify font-bold text-2xl">Daily Soundtrack</span>
                <div class="flex gap-6">
                    <div class="flex flex-col w-[170px] items-start gap-2">
                        <img
                            class="rounded-md object-cover" 
                            src="https://pickasso.spotifycdn.com/image/ab67c0de0000deef/dt/v1/img/radio/artist/61nn6nOoLWjVC1ER2qFAvN/en"/>
                        <span class="text-sm text-neutral-300">With Earl Agustin, Adie, Rob Deniel and more</span>
                    </div>
                    <div class="flex flex-col w-[170px] items-start gap-2">
                        <img
                            class="rounded-md object-cover" 
                            src="https://daylist.spotifycdn.com/playlist-covers-mix/en/evening_default.jpg"/>
                        <span class="text-sm text-neutral-300">With Earl Agustin, Adie, Rob Deniel and more</span>
                    </div>
                    <div class="flex flex-col w-[170px] items-start gap-2">
                        <img
                            class="rounded-md object-cover" 
                            src="https://pickasso.spotifycdn.com/image/ab67c0de0000deef/dt/v1/img/radio/artist/5F6Eu8EFrLQXOqgEj5gbhJ/en"/>
                        <span class="text-sm text-neutral-300">With Earl Agustin, Adie, Rob Deniel and more</span>
                    </div>
                    <div class="flex flex-col w-[170px] items-start gap-2">
                        <img
                            class="rounded-md object-cover" 
                            src="https://pickasso.spotifycdn.com/image/ab67c0de0000deef/dt/v1/img/radio/artist/20wkVLutqVOYrc0kxFs7rA/en"/>
                        <span class="text-sm text-neutral-300">With Earl Agustin, Adie, Rob Deniel and more</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
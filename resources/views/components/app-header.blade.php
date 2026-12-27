<header class="flex items-center gap-1 px-3">
    <button x-show="screen === 'home'" class="flex items-center gap-1 ps-2 text-brand" @click="go('privacy')" aria-label="عن دِرع والخصوصية">
        <x-mark /><span class="text-display font-extrabold">دِرع</span>
    </button>
    <button x-show="screen !== 'home'" @click="back()" class="grid size-12 place-items-center text-brand" aria-label="رجوع"><i x-icon="'ArrowRight'"></i></button>
    <h1 class="grow" id="screen-title" :class="screen === 'home' && 'sr-only'" x-text="titles[screen]" aria-live="polite"></h1>
    <button id="connectivity" @click="go('offline')" class="ms-auto flex min-w-[104px] items-center justify-center gap-1.5 text-small font-bold text-brand">
        <i x-icon="online ? 'Wifi' : 'WifiOff'" class="size-[18px]"></i>
        <span x-text="online ? 'متصل' : 'دون اتصال'"></span>
    </button>
</header>

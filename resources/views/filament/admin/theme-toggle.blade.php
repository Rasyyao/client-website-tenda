<button
    type="button"
    data-theme-toggle
    x-data="{ isDark: document.documentElement.classList.contains('dark') }"
    x-on:theme-changed.window="$nextTick(() => isDark = document.documentElement.classList.contains('dark'))"
    x-on:click="$dispatch('theme-changed', isDark ? 'light' : 'dark')"
    x-bind:aria-label="isDark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
    x-bind:title="isDark ? 'Mode terang' : 'Mode gelap'"
    aria-label="Ganti mode tampilan"
    class="fi-icon-btn relative flex size-9 items-center justify-center rounded-full text-gray-500 outline-none transition hover:bg-gray-100 hover:text-primary-600 focus-visible:ring-2 focus-visible:ring-primary-500 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-primary-400"
>
    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedMoon" class="size-5" x-show="! isDark" />
    <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedSun" class="size-5" x-show="isDark" x-cloak />
</button>

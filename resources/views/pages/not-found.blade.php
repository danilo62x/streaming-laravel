<x-layout.blank :pageTitle="$pageTitle">
    <div class="flex min-h-screen flex-col items-center justify-center bg-gray-950 px-4 text-center text-white" x-data>
        <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-brand-500/15 text-brand-400">
            <x-icon name="film" :size="40" />
        </span>
        <p class="mt-8 text-7xl font-extrabold tracking-tight">404</p>
        <h1 class="mt-3 text-xl font-bold" x-text="$t('notFound.title')"></h1>
        <p class="mt-2 max-w-md text-sm text-white/60" x-text="$t('notFound.desc')"></p>
        <a href="{{ route('home') }}" class="mt-8 flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600">
            <x-icon name="play" :size="18" /> <span x-text="$t('notFound.home')"></span>
        </a>
    </div>
</x-layout.blank>

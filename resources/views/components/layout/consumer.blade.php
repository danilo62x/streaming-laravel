{{-- Consumer site layout: translucent OTT navbar over a hero + footer. --}}
<!DOCTYPE html>
<html lang="pt-BR" :class="{ 'dark': $store.ui.darkMode }" x-data>
<head>
    @include('layouts.partials-head')
</head>
<body>
    <div class="flex min-h-screen flex-col bg-gray-950" x-data>
        <x-layout.consumer-navbar />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-layout.consumer-footer />
        <x-ui.toast-stack />
    </div>
    @stack('scripts')
</body>
</html>

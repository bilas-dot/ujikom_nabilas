<x-filament-panels::page class="fi-dashboard-page min-h-screen overflow-hidden p-0 m-0">
    <div class="flex items-center justify-center h-full w-full">
        <div class="flex items-center gap-3">
            <x-filament::icon
                icon="heroicon-o-user-circle"
                class="w-8 h-8 text-primary-500"
            />

            <div class="text-left">
                <h2 class="text-3xl font-bold leading-tight">
                    Selamat datang kembali, {{ auth()->user()->name }}
                </h2>
                <p class="text-gray-600 text-base mt-1">
                    Semoga harimu menyenangkan dan penuh produktivitas.
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::page>

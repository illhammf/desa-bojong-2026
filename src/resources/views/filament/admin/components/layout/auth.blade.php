<x-filament-panels::layout.base :livewire="$livewire">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/masuk.css') }}?v={{ filemtime(public_path('css/masuk.css')) }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/masuk.js') }}?v={{ filemtime(public_path('js/masuk.js')) }}" defer></script>
    @endpush

    {{ $slot }}
</x-filament-panels::layout.base>

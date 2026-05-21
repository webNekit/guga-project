<x-layout.app :title="$service->name.' — Услуги Haval'">
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap">
        <nav class="text-label-sm text-secondary mb-6">
            <a href="{{ route('services.index') }}" wire:navigate class="hover:text-primary">Услуги</a>
            <span> / </span>
            <span class="text-primary">{{ $service->name }}</span>
        </nav>

        <h1 class="text-headline-lg font-semibold text-primary mb-4">{{ $service->name }}</h1>
        @if ($service->formattedPrice())
            <p class="text-headline-md font-bold text-primary mb-6">{{ $service->formattedPrice() }}</p>
        @endif
        <p class="text-body-lg text-secondary max-w-2xl mb-12">{{ $service->description }}</p>

        <div class="max-w-md">
            <livewire:callback-form />
        </div>
    </section>
</x-layout.app>

<x-layout.app title="Услуги — Haval Volgograd">
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap">
        <h1 class="text-headline-lg font-semibold text-primary mb-2">Услуги</h1>
        <p class="text-secondary mb-12">Сервис, ТО, кузовные работы и дополнительные услуги дилерского центра.</p>

        @forelse ($services as $category => $items)
            <div class="mb-12">
                <h2 class="text-headline-md font-semibold text-primary mb-6">{{ $category ?: 'Общие услуги' }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($items as $service)
                        <a href="{{ route('services.show', $service) }}" wire:navigate class="bg-surface rounded-2xl p-6 border border-outline-variant hover:shadow-md transition-shadow flex justify-between items-start gap-4">
                            <div>
                                <h3 class="font-semibold text-primary mb-2">{{ $service->name }}</h3>
                                <p class="text-label-sm text-secondary">{{ $service->description }}</p>
                            </div>
                            @if ($service->formattedPrice())
                                <span class="font-bold text-primary whitespace-nowrap">{{ $service->formattedPrice() }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-secondary">Список услуг обновляется.</p>
        @endforelse

        <div class="mt-16 max-w-2xl mx-auto">
            <h2 class="text-headline-md font-semibold text-primary mb-4 text-center">Запчасти по VIN</h2>
            <livewire:vin-search />
        </div>
    </section>
</x-layout.app>

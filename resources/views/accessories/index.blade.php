<x-layout.app title="Аксессуары — HAVAL">
    @include('pages._layout-section', ['title' => 'Аксессуары', 'subtitle' => 'Оригинальные аксессуары и моторное масло HAVAL.'])
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap">
        @foreach ($accessories as $category => $items)
            <div class="mb-12">
                <h2 class="text-headline-md font-semibold text-primary mb-6">{{ $category ?: 'Каталог' }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($items as $item)
                        <div class="bg-surface rounded-xl p-6 border border-outline-variant">
                            <h3 class="font-semibold text-primary">{{ $item->name }}</h3>
                            <p class="text-label-sm text-secondary mt-2">{{ $item->description }}</p>
                            @if ($item->price)
                                <p class="font-bold text-primary mt-4">{{ number_format($item->price, 0, ',', ' ') }} ₽</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>
</x-layout.app>

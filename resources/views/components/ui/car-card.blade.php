@props(['car'])

<div class="bg-surface rounded-2xl p-6 shadow-sm border border-outline-variant flex flex-col">
    @if ($car->hero_image || $car->galleryItems->first())
        <img
            src="{{ $car->hero_image ?? $car->galleryItems->first()?->url() }}"
            alt="{{ $car->name }}"
            class="w-full h-[200px] object-cover rounded-lg mb-6"
        >
    @else
        <div class="w-full h-[200px] bg-surface-container-low rounded-lg mb-6 flex items-center justify-center text-secondary">
            <span class="material-symbols-outlined text-4xl">directions_car</span>
        </div>
    @endif

    <h3 class="text-headline-md font-semibold text-primary mb-4">{{ $car->brand }} {{ $car->name }}</h3>

    <div class="grid grid-cols-2 gap-4 mb-6 text-secondary text-label-sm">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">directions_car</span>
            {{ $car->category->label() }}
        </div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">person</span>
            {{ $car->seats }} мест
        </div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">settings</span>
            {{ $car->drive_type->label() }}
        </div>
        <div class="flex items-center gap-2 font-semibold text-primary">
            от {{ $car->formattedPrice() }}
        </div>
    </div>

    <div class="mt-auto flex flex-col gap-2">
        <a href="{{ route('cars.show', $car) }}" wire:navigate class="w-full text-center bg-primary text-on-primary py-3 rounded-full font-label-sm hover:bg-primary/90 transition-colors">
            О модели
        </a>
        <a href="{{ route('stock.index', ['model' => $car->slug]) }}" wire:navigate class="w-full text-center bg-surface text-primary border border-outline-variant py-3 rounded-full font-label-sm hover:bg-surface-container-low transition-colors">
            В наличии
        </a>
    </div>
</div>

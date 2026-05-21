<?php

use App\Models\CarModel;
use Livewire\Component;

new class extends Component
{
    public int $slide = 0;

    public function with(): array
    {
        return [
            'slides' => CarModel::query()
                ->where('is_active', true)
                ->where('show_in_hero', true)
                ->orderBy('sort_order')
                ->get(),
        ];
    }

    public function next(): void
    {
        $count = CarModel::query()->where('show_in_hero', true)->where('is_active', true)->count();
        if ($count > 0) {
            $this->slide = ($this->slide + 1) % $count;
        }
    }

    public function prev(): void
    {
        $count = CarModel::query()->where('show_in_hero', true)->where('is_active', true)->count();
        if ($count > 0) {
            $this->slide = ($this->slide - 1 + $count) % $count;
        }
    }
};
?>

<div>
    @if ($slides->isNotEmpty())
        <section class="relative bg-primary text-on-primary overflow-hidden">
            @foreach ($slides as $index => $car)
                <div
                    class="transition-opacity duration-500 {{ $slide === $index ? 'opacity-100' : 'opacity-0 absolute inset-0 pointer-events-none' }}"
                    wire:key="slide-{{ $car->id }}"
                >
                    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-16 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center min-h-[420px]">
                        <div>
                            @if ($car->badge)
                                <span class="text-label-sm opacity-80 block mb-2">{{ $car->badge }}</span>
                            @endif
                            <h2 class="text-display-lg-mobile md:text-display-lg font-bold mb-4">HAVAL {{ $car->name }}</h2>
                            @if ($car->tagline)
                                <p class="text-body-lg opacity-90 mb-6 max-w-md">{{ $car->tagline }}</p>
                            @endif
                            <p class="text-headline-md font-semibold mb-8">от {{ $car->formattedPrice() }}</p>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('cars.show', $car) }}" wire:navigate class="bg-on-primary text-primary px-8 py-3 rounded-full font-label-sm hover:opacity-90">
                                    Подробнее
                                </a>
                                <a href="{{ route('stock.index', ['model' => $car->slug]) }}" wire:navigate class="border border-on-primary/40 px-8 py-3 rounded-full font-label-sm hover:bg-on-primary/10">
                                    В наличии
                                </a>
                            </div>
                        </div>
                        <div class="hidden lg:flex justify-center opacity-90">
                            <span class="material-symbols-outlined text-[200px]">directions_car</span>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($slides->count() > 1)
                <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-4">
                    <button type="button" wire:click="prev" class="w-10 h-10 rounded-full border border-on-primary/30 flex items-center justify-center hover:bg-on-primary/10">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <div class="flex gap-2 items-center">
                        @foreach ($slides as $index => $car)
                            <button type="button" wire:click="$set('slide', {{ $index }})" @class([
                                'w-2 h-2 rounded-full transition-all',
                                'bg-on-primary w-6' => $slide === $index,
                                'bg-on-primary/40' => $slide !== $index,
                            ])></button>
                        @endforeach
                    </div>
                    <button type="button" wire:click="next" class="w-10 h-10 rounded-full border border-on-primary/30 flex items-center justify-center hover:bg-on-primary/10">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
            @endif
        </section>
    @endif
</div>

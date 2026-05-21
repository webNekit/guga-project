{{-- Shared page hero --}}
<section class="bg-primary text-on-primary py-16">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <h1 class="text-headline-lg font-bold mb-2">{{ $title }}</h1>
        @isset($subtitle)
            <p class="text-body-lg opacity-90 max-w-2xl">{{ $subtitle }}</p>
        @endisset
    </div>
</section>

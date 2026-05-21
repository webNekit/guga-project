<x-layout.app title="Блог — Haval Volgograd">
    <section class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-section-gap">
        <h1 class="text-headline-lg font-semibold text-primary mb-2">Блог</h1>
        <p class="text-secondary mb-12">Новости, обзоры и советы от официального дилера Haval.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" wire:navigate class="bg-surface rounded-2xl p-6 border border-outline-variant hover:shadow-md transition-shadow block">
                    <p class="text-label-sm text-secondary mb-2">{{ $post->published_at?->format('d.m.Y') }}</p>
                    <h2 class="text-headline-md font-semibold text-primary mb-3">{{ $post->title }}</h2>
                    <p class="text-secondary text-label-sm line-clamp-4">{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                </a>
            @empty
                <p class="col-span-full text-secondary">Статьи скоро появятся.</p>
            @endforelse
        </div>

        <div class="mt-12">{{ $posts->links() }}</div>
    </section>
</x-layout.app>

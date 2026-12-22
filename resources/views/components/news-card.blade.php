@props(['post'])
<article class="card-surface overflow-hidden flex flex-col h-full group">
    <a href="{{ route('posts.show', $post['slug']) }}" class="block overflow-hidden">
        <img src="{{ asset($post['image']) }}" alt="{{ $post['title'] }}" class="w-full h-52 object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02]" loading="lazy">
    </a>
    <div class="p-5 flex flex-col gap-3 flex-1">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="chip {{ $post['category'] === 'Pengumuman' ? 'bg-coral-soft text-on-coral-soft' : 'bg-sea-soft text-on-sea-soft' }}">{{ $post['category'] }}</span>
            <time class="text-xs text-outline font-medium tabular-nums" datetime="{{ $post['date_iso'] }}">{{ $post['date'] }}</time>
        </div>
        <h3 class="font-bold text-lg leading-snug text-dark-teal">
            <a href="{{ route('posts.show', $post['slug']) }}" class="hover:text-sea-teal transition-colors">{{ $post['title'] }}</a>
        </h3>
        <p class="text-sm text-on-surface-variant leading-relaxed line-clamp-3">{{ $post['excerpt'] }}</p>
        <div class="mt-auto pt-2">
            <a href="{{ route('posts.show', $post['slug']) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">
                Baca selengkapnya
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</article>

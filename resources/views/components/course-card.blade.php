@props(['course'])
<article class="card-surface overflow-hidden flex flex-col h-full group">
    <div class="relative overflow-hidden">
        <img src="{{ asset($course['image']) }}" alt="{{ $course['title'] }}" class="w-full h-52 object-cover transition-transform duration-300 ease-out group-hover:scale-[1.02]" loading="lazy">
        <span class="absolute top-4 left-4 chip bg-surface-lowest/95 text-dark-teal border border-outline-variant/60 shadow-sm">
            {{ $course['category'] }}
        </span>
    </div>
    <div class="p-5 flex flex-col gap-3 flex-1">
        <div class="flex items-center gap-4 text-xs text-on-surface-variant font-medium">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-sea-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <span class="tabular-nums">{{ $course['duration_days'] }}</span> hari
            </span>
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 text-sea-teal" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.745 3.745 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                Sertifikat
            </span>
        </div>
        <h3 class="font-bold text-lg leading-snug text-dark-teal">
            <a href="{{ route('courses.show', $course['slug']) }}" class="hover:text-sea-teal transition-colors">{{ $course['title'] }}</a>
        </h3>
        <p class="text-sm text-on-surface-variant leading-relaxed line-clamp-3">{{ $course['description'] }}</p>
        <div class="mt-auto pt-3 border-t border-outline-variant/50 flex items-center justify-between gap-3">
            <span class="text-xs text-outline">Kuota terbatas</span>
            <a href="{{ route('courses.show', $course['slug']) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sea-teal hover:text-dark-teal transition-colors">
                Lihat detail
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
            </a>
        </div>
    </div>
</article>

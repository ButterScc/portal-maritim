@props([
    'items',
    'formTitle' => 'Tambah / Sunting',
    'editing' => null,
    'indexRoute' => null,
])

<div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-xl items-start">
    <section class="xl:col-span-7 flex flex-col gap-gutter-md" aria-label="Daftar Data">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <p class="font-label text-label-md text-light-on-surface-variant tabular-nums">Total {{ $items->total() }} data</p>
            @if($editing && $indexRoute)
                <a href="{{ route($indexRoute) }}" class="font-label text-label-md text-light-primary hover:underline">Batal sunting</a>
            @endif
        </div>

        <div class="w-full overflow-x-auto bg-light-surface-container-lowest rounded-xl shadow-sm border border-light-outline-variant/60">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    {{ $thead }}
                </thead>
                <tbody class="divide-y divide-light-outline-variant/50">
                    {{ $rows }}
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="bg-light-surface-container-lowest rounded-xl border border-light-outline-variant/60 px-gutter-md py-gutter-sm">
                {{ $items->links() }}
            </div>
        @endif
    </section>

    <section id="form" class="xl:col-span-5 bg-light-surface-container-lowest rounded-2xl p-gutter-lg shadow-sm border border-light-outline-variant/60 flex flex-col gap-gutter-md" aria-label="{{ $formTitle }}">
        <h2 class="font-headline text-title-lg text-dark-teal">{{ $formTitle }}</h2>
        {{ $form }}
    </section>
</div>

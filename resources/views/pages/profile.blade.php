<x-layouts.app :title="$title">
    <section class="px-4 sm:px-6 lg:px-8 py-10">
        <div class="max-w-7xl mx-auto">
            <div class="bg-surface-low rounded-[28px] p-8 sm:p-10 border border-outline-variant/50 mb-10">
                <x-section-heading eyebrow="Tentang Kampus" :title="$title" description="Mengenal identitas, arah, dan nilai yang menggerakkan Universitas Maritim Nusantara." />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-8">
                    <div class="card-surface p-6 sm:p-8">
                        <h3 class="font-bold text-xl text-dark-teal mb-3">Profil Universitas</h3>
                        <p class="text-on-surface-variant leading-relaxed">{{ $profile['about'] }}</p>
                    </div>

                    <div class="card-surface p-6 sm:p-8">
                        <h3 class="font-bold text-xl text-dark-teal mb-3">Visi</h3>
                        <p class="text-on-surface-variant leading-relaxed">{{ $profile['vision'] }}</p>
                    </div>

                    <div class="card-surface p-6 sm:p-8">
                        <h3 class="font-bold text-xl text-dark-teal mb-4">Misi</h3>
                        <ol class="space-y-3">
                            @foreach($profile['missions'] as $mission)
                                <li class="flex gap-3 text-on-surface-variant leading-relaxed">
                                    <span class="w-7 h-7 rounded-full bg-sea-soft text-sea-teal flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">{{ $loop->iteration }}</span>
                                    <span>{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="card-surface overflow-hidden">
                        <img src="{{ $leader['photo_url'] ?? '' }}" alt="Foto {{ $leader['name'] }}" class="w-full h-72 object-cover">
                        <div class="p-6">
                            <p class="text-xs font-semibold tracking-wide uppercase text-sea-teal mb-2">Pimpinan</p>
                            <p class="font-bold text-dark-teal">{{ $leader['name'] }}</p>
                            <p class="text-sm text-on-surface-variant mt-1">{{ $leader['role'] }}</p>
                        </div>
                    </div>

                    <div class="bg-dark-teal rounded-2xl p-6 text-white">
                        <h3 class="font-bold text-lg mb-4">Nilai-Nilai Maritim</h3>
                        <div class="space-y-4">
                            @foreach($profile['values'] as $value)
                                <div>
                                    <p class="font-semibold text-coral text-sm">{{ $value['title'] }}</p>
                                    <p class="text-sm text-white/75 leading-relaxed">{{ $value['description'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>


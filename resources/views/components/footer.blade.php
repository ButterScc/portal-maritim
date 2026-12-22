<footer class="bg-dark-teal text-inverse-on-surface mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="w-10 h-10 rounded-full bg-sea-teal text-white flex items-center justify-center" aria-hidden="true">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 18h18"/><path d="M5 14l7-9 7 9"/><path d="M12 5v13"/><path d="M7 14h10"/>
                        </svg>
                    </span>
                    <div>
                        <p class="font-bold text-white leading-tight">Universitas Maritim Nusantara</p>
                        <p class="text-xs text-white/70">Pelayaran, Riset, dan Masa Depan Bahari</p>
                    </div>
                </div>
                <p class="text-sm text-white/75 leading-relaxed">
                    Pusat pendidikan, pelatihan, dan inovasi maritim yang menyiapkan sumber daya manusia pelayaran unggul bagi Indonesia.
                </p>
            </div>

            <div>
                <h2 class="font-semibold text-white text-sm tracking-wide mb-4">Tautan</h2>
                <ul class="space-y-2 text-sm">
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('profile') }}">Profil &amp; Visi Misi</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('study-programs') }}">Program Studi</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('facilities') }}">Fasilitas</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('posts.index') }}">Berita &amp; Pengumuman</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('courses.index') }}">Pelatihan Bahari</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-white text-sm tracking-wide mb-4">Layanan Maritim</h2>
                <ul class="space-y-2 text-sm">
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('schedules.index') }}">Jadwal Kapal Latih</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('tracking.index') }}">Pelacakan Kapal</a></li>
                    <li><a class="text-white/75 hover:text-white transition-colors" href="{{ route('courses.index') }}">Pendaftaran Pelatihan</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-white text-sm tracking-wide mb-4">Kontak</h2>
                <ul class="space-y-3 text-sm text-white/75">
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-coral" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                        </span>
                        <span>Jl. Pelayaran Nusantara No. 1, Jakarta Utara 14110</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-coral" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        </span>
                        <span>(021) 550-2026</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-coral" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        </span>
                        <span>informasi@maritimnusantara.ac.id</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-white/60">
            <p>&copy; {{ date('Y') }} Universitas Maritim Nusantara. Seluruh hak cipta dilindungi.</p>
            <p>Portal informasi publik &bull; Bahasa Indonesia</p>
        </div>
    </div>
</footer>

Baca AGENTS.md, docs/PRD.md, dan folder design/. Tampilkan dulu ringkasan isi PRD yang kamu baca (judul bagiannya) untuk memastikan terbaca, lalu rencana. Jangan mengerjakan sebelum saya setujui. Tugas: bangun FRONTEND halaman publik saja.

Layout Blade dengan komponen navbar, footer, card berita, dan judul bagian
Halaman: beranda, profil dan visi-misi, program studi, fasilitas, daftar dan detail berita, pelatihan bahari (daftar, pencarian, filter kategori, detail), jadwal kapal latih (daftar, filter status dan kapal), Pelacakan Kapal
Beranda: 3 pelatihan unggulan dan 5 jadwal kapal latih terdekat
Pelacakan Kapal: Leaflet dipasang lewat npm dan Vite (bukan CDN), dengan pilihan lapisan peta jalan, satelit, dan peta laut (OpenSeaMap), penanda kapal, jejak rute, popup, skala, layar penuh, panel daftar kapal, dan atribusi peta. Posisi kapal memakai data contoh dari controller (koordinat perairan Indonesia).
Tailwind CSS dan Alpine.js (hero slider, menu mobile) melalui Vite, bukan CDN
Ikuti design/DESIGN.md
Data contoh disiapkan di controller. DILARANG membuat migration, API posisi, atau query database di tahap ini. Setelah disetujui, kerjakan, jalankan npm run build dan php artisan test, lalu periksa semua route publik.
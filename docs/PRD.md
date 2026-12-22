# PRD Portal Institusi Universitas Maritim Nusantara

## 1. Latar belakang dan tujuan
Portal profil resmi universitas maritim sebagai pusat informasi publik.
Konten dikelola admin dan editor. Pembeda: informasi pelatihan bahari,
jadwal kapal latih, dan pelacakan posisi kapal latih pada peta.

## 2. Pengguna
- Pengunjung: calon mahasiswa, taruna, orang tua, mitra, peserta pelatihan
- Editor: mengelola berita, pengumuman, pelatihan bahari, dan jadwal kapal latih
- Admin: mengelola seluruh konten, kapal, token perangkat, dan pengguna
- Perangkat kapal (ESP32 + GPS) atau simulator: mengirim posisi lewat API

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, pelatihan
bahari unggulan, jadwal kapal latih terdekat), profil dan visi-misi,
program studi, fasilitas, daftar/pencarian/detail berita, halaman pelatihan
bahari, halaman jadwal kapal latih, halaman Pelacakan Kapal (peta),
footer berisi kontak dan tautan.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita,
pengumuman, program studi, fasilitas, pelatihan bahari, jadwal kapal latih,
kapal latih (termasuk token API), pengguna.

## 5. Hak akses
- Admin: semua modul
- Editor: berita, pengumuman, pelatihan bahari, jadwal kapal latih.
  Editor ditolak (403) pada manajemen pengguna dan manajemen kapal/token.

## 6. Data
users, hero_slides, pages (sambutan, visi-misi), posts (berita dan
pengumuman), study_programs, facilities, maritime_courses,
training_ships, training_ship_schedules, ship_positions

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik
pada konten publik, pembatasan laju (rate limit) pada API posisi.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Peta: Leaflet dipasang lewat npm dan Vite (bukan CDN).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.
Tanpa API key berbayar atau rahasia di kode.

## 9. Di luar lingkup
Pendaftaran mahasiswa baru online, SIAKAD, pembayaran pelatihan,
perangkat keras GPS sungguhan (hanya dirancang, dibuktikan lewat simulator).

## 10. Modul khusus: Pelatihan Bahari dan Jadwal Kapal Latih

### 10.1 Pelatihan bahari (maritime_courses)
Judul, slug unik, kategori, deskripsi, durasi (hari), persyaratan, gambar,
status aktif.
- Halaman pelatihan: daftar berpaginasi, pencarian, filter kategori,
  detail per slug
- Beranda menampilkan 3 pelatihan unggulan

### 10.2 Jadwal kapal latih (training_ship_schedules)
Kapal (relasi ke training_ships), pelatihan (relasi ke maritime_courses),
pelabuhan berangkat, tujuan, tanggal berangkat, tanggal kembali, kuota,
status (terjadwal, berlayar, selesai, batal), catatan.
- Halaman jadwal: daftar berpaginasi, filter status dan kapal
- Beranda menampilkan 5 jadwal terdekat yang belum lewat
- Jadwal berstatus "berlayar" menautkan ke peta kapalnya
- Validasi: tanggal kembali tidak boleh lebih awal dari tanggal berangkat;
  kuota harus lebih dari 0

### 10.3 Pelacakan kapal latih
Data kapal (training_ships): nama, slug unik, kode kapal, token API
(disimpan sebagai hash), status aktif.
Data posisi (ship_positions): kapal, latitude, longitude, kecepatan (knot),
arah (derajat), waktu pencatatan.
- Perangkat atau simulator mengirim posisi lewat
  POST /api/ships/{kapal}/positions dengan token. Validasi: latitude -90
  sampai 90, longitude -180 sampai 180, kecepatan 0 atau lebih, arah 0 sampai 360.
  Token tidak valid ditolak (401). API dibatasi laju.
- Halaman publik Pelacakan Kapal memakai Leaflet dengan pilihan lapisan:
  peta jalan, satelit, dan peta laut (OpenSeaMap). Menampilkan penanda
  kapal berputar sesuai arah, jejak rute, garis rencana rute, skala,
  layar penuh, popup informasi (nama, kecepatan, posisi, waktu), dan
  panel daftar kapal. Atribusi sumber peta wajib tampil.
- Peta memuat ulang posisi tiap 10 detik (polling) dari
  GET /api/ships/positions/latest
- Admin dapat mengelola kapal dan membuat ulang token API
- Simulator: perintah php artisan ships:simulate menggerakkan kapal
  sepanjang rute pelabuhan untuk demo

## 11. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna
- Tampilan rapi pada lebar 360 px dan 1366 px
- Pelatihan dan jadwal yang disimpan tampil di beranda dan halaman masing-masing
- Jadwal yang sudah lewat tidak tampil di beranda
- Jadwal dengan tanggal kembali lebih awal dari tanggal berangkat ditolak
  dengan pesan kesalahan
- Permintaan posisi tanpa token valid ditolak (401); posisi valid muncul
  di peta dan tersimpan di ship_positions
- Peta menampilkan kapal, jejak rute, dan dapat berganti lapisan
- Minimal 5 feature test lulus, termasuk satu untuk editor 403 dan satu
  untuk API posisi 401

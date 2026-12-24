# Prompt backend (kirim ke OpenCode satu per satu, tunggu lolos uji sebelum lanjut)

## TAHAP 1: Database dan data
Baca AGENTS.md dan docs/PRD.md. Tahap 1 BACKEND: database dan data saja.
Tampilkan ringkasan isi PRD yang kamu baca, lalu rencana, dan tunggu
persetujuan saya.
- Buat migration, model, dan relasi Eloquent untuk 10 tabel di PRD bagian 6:
  users (tambahkan kolom role: admin atau editor), hero_slides, pages,
  posts (kolom tipe: berita atau pengumuman), study_programs, facilities,
  maritime_courses, training_ships (token_hash, bukan token mentah),
  training_ship_schedules (relasi ke kapal dan pelatihan), ship_positions
- Slug unik pada posts, maritime_courses, dan training_ships
- Seeder dengan data contoh bertema maritim yang sama dengan tampilan
  frontend. Akun admin dan editor dibuat dari ADMIN_* dan EDITOR_* di .env,
  password di-hash, TIDAK ditulis di kode.
- Ganti data contoh di controller publik dengan query Eloquent, termasuk
  paginasi, pencarian, dan filter sesuai PRD. Jangan mengubah tampilan.
- Hindari raw SQL dan fungsi khusus MySQL agar portabel ke PostgreSQL.
Setelah disetujui, jalankan php artisan migrate:fresh --seed dan
php artisan test, periksa semua halaman publik, lalu laporkan berkas
yang berubah.

## TAHAP 2: Login dan role
Tahap 2 BACKEND: autentikasi dan hak akses, sesuai PRD bagian 4 dan 5.
Tampilkan rencana dulu dan tunggu persetujuan saya.
- Halaman login admin (gaya mengikuti design/login-admin), logout,
  proteksi CSRF, dan pembatasan percobaan login
- Dashboard admin di /admin dengan sidebar (gaya mengikuti
  design/dashboard-admin), menu hanya yang boleh diakses sesuai role
- Role admin: semua modul. Role editor: hanya berita, pengumuman,
  pelatihan bahari, dan jadwal kapal latih.
- Gunakan middleware dan Policy. Editor yang membuka manajemen pengguna
  atau manajemen kapal harus mendapat 403.
- Pengguna yang belum login diarahkan ke halaman login.
Setelah disetujui, kerjakan, tambahkan feature test (login berhasil dan
gagal, editor 403 di manajemen pengguna), jalankan php artisan test,
dan laporkan berkas yang berubah. Sebutkan URL login dan dashboard.

## TAHAP 3: CRUD admin, API posisi, simulator
Tahap 3 BACKEND: modul admin dan modul khusus sesuai PRD bagian 4 dan 10.
Tampilkan rencana dulu dan tunggu persetujuan saya.
- CRUD admin dengan Form Request (validasi di server) dan paginasi untuk:
  hero slider, sambutan dan visi-misi, berita, pengumuman, program studi,
  fasilitas, pelatihan bahari, jadwal kapal latih, kapal latih, pengguna.
  Gaya tabel dan form mengikuti design/kelola-berita.
- Validasi jadwal: tanggal kembali tidak boleh lebih awal dari tanggal
  berangkat, kuota lebih dari 0.
- Kapal latih: admin dapat membuat ulang token; simpan hanya hash token
  dan tampilkan token mentah satu kali saat dibuat.
- API: POST /api/ships/{kapal}/positions dengan token, validasi latitude
  -90 sampai 90, longitude -180 sampai 180, kecepatan >= 0, arah 0 sampai
  360, rate limit, token salah mendapat 401. GET /api/ships/positions/latest
  untuk peta.
- Halaman Pelacakan Kapal mengambil posisi dari API dan memuat ulang
  tiap 10 detik, bukan dari data contoh.
- Perintah php artisan ships:simulate untuk menggerakkan kapal sepanjang
  rute pelabuhan sebagai simulator demo.
- Total minimal 5 feature test, termasuk: editor 403, API posisi tanpa
  token 401, API posisi valid tersimpan, validasi tanggal jadwal, dan
  halaman publik menampilkan data dari database.
Setelah disetujui, kerjakan, jalankan php artisan test, dan laporkan
berkas yang berubah.

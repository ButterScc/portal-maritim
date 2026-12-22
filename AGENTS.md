# Aturan proyek
Peran: kamu pengembang Laravel senior.
Sumber kebenaran: docs/PRD.md. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL.
Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL dan fungsi khusus MySQL agar portabel ke PostgreSQL.
- Jangan menulis kredensial di kode; gunakan .env. Jangan commit .env.
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana dan tunggu
  persetujuan.
- Tahap frontend: data contoh di controller, DILARANG membuat migration
  atau query database.
- Lingkungan Windows: jangan memakai composer run dev (php artisan pail
  gagal tanpa ekstensi pcntl). Pakai php artisan serve dan npm run dev.
- Setelah selesai, jalankan pengujian dan laporkan berkas yang berubah.

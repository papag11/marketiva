# Perbaikan lokal yang sudah diterapkan

## Yang diubah
- Default lokal memakai `CACHE_STORE=file` agar tidak bergantung ke tabel cache.
- Default lokal memakai `QUEUE_CONNECTION=sync` agar request tidak menunggu queue worker.
- `APP_URL` diarahkan ke `http://127.0.0.1:8000`.
- Semua hitungan notifikasi dibuat aman bila tabel `notifications` belum ada.
- Script `composer dev` diringankan menjadi hanya `php artisan serve` + `npm run dev`.

## Langkah jalan paling ringan
```bash
php artisan optimize:clear
php artisan migrate
php artisan serve
```

Karena proyek ini sudah memiliki hasil build di `public/build`, untuk uji tampilan dasar Anda bisa mencoba tanpa `npm run dev` terlebih dahulu.

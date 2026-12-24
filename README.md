# Weton Online

## Pembayaran pembacaan lengkap (Kasera Pay QRIS)

Kalkulator Weton serta data Primbon tetap berbasis file PHP; MySQL dipakai untuk transaksi Kasera Pay.

1. Buat database MySQL kosong di hosting, lalu impor [database/schema.sql](database/schema.sql).
   Untuk instalasi lama, jalankan sekali [database/migrations/004_kasera_pay.sql](database/migrations/004_kasera_pay.sql). Migration ini mempertahankan data historis dan menjadikan email nullable.
2. Satu-satunya konfigurasi aplikasi adalah environment variables yang dibaca oleh [config/config.php](config/config.php). Untuk local, salin `.env.example` menjadi `.env` lalu isi nilainya; loader kecil di `config/config.php` hanya mengisi environment variable yang belum ada. Untuk deployment, gunakan key yang sama pada panel hosting atau `.env` yang diunggah terpisah dari source code. File `.env` tidak di-commit.
3. Atur `KASERA_ENV`, `KASERA_API_KEY`, `KASERA_WEBHOOK_SECRET`, `APP_URL`, dan kredensial `DB_*`. Daftarkan URL webhook HTTPS `https://domain-anda/api/kasera/notification` pada dashboard Kasera untuk mode test dan live (secret tiap mode berbeda).

Beranda (`index.php`) hanya memuat isian cepat yang dikirim ke `cek-weton.php`. Halaman itu menampilkan petikan Watak Bayi gratis lalu tombol bayar. Hasil lengkapnya dirender `index.php` lewat `payment/kasera-result.php`.

Ada dua produk: pembacaan weton lengkap (`PaymentService::AMOUNT`, order `WETON-…`) dan kecocokan jodoh (`PaymentService::JODOH_AMOUNT`, order `JODOH-…`). Pembayaran jodoh dinyalakan atau dimatikan lewat `PaymentService::JODOH_BERBAYAR`. Untuk pesanan jodoh, data pria disimpan di `birth_date` dan `birth_time`, sedangkan data wanita ikut di kolom `weton`.

Status frontend dipoll dari database; status tidak pernah ditentukan oleh modal/redirect. Endpoint notification memverifikasi signature HMAC-SHA256 Kasera dari raw body, membatasi timestamp lima menit, dan mendeduplikasi event sebelum menandai transaksi `PAID`.

# Rekap Jam Kerja Karyawan

Aplikasi backend-first Laravel 13 / PHP 8.3+ / MySQL untuk rekap laporan kerja alat dan operator lapangan.

## Jalankan

1. `composer install`
2. Salin `.env.example` menjadi `.env`, set MySQL (`DB_DATABASE=rekap_jam_kerja`).
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan serve`

Seeder demo:
- Admin: `admin@example.com` / `password`
- Operator: `operator@example.com` / `password`

## ERD ringkas

- `users` 1--0..1 `operators` melalui `operators.user_id`.
- `operators` 1--* `work_logs`.
- `customer_projects` 1--* `work_logs`.
- `equipment` 1--* `work_logs`.
- `users` 1--* `work_logs` sebagai `created_by` / `edited_by`.
- `work_logs` 1--* `work_log_audits`.
- Audit menyimpan `field`, `old_value`, `new_value`, `user_id`, `changed_at`.

Relasi Eloquent ada pada model `User`, `Operator`, `Equipment`, `WorkLog`, dan `WorkLogAudit`.

## Fitur utama

- Auth session standar dengan role `admin` / `operator`.
- Middleware `role` dan policy `WorkLogPolicy` mencegah IDOR edit laporan milik operator lain.
- Operator hanya dapat membuat/edit laporan miliknya. Server memaksa `operator_id` akun login.
- Admin membuat master Customer/Project; operator memilih Customer/Project pada form laporan.
- Admin dapat filter rentang tanggal/operator/alat/customer, sorting, edit koreksi, dan export Excel.
- Laporan tidak lagi menyimpan atau menerima upload foto kertas.
- Excel berisi periode, header tebal, jam numeric, satu tab per operator, laporan lengkap, dan total jam periode.
- Flag `ALLOW_PUBLIC_REPORT_SUBMISSION=false` tersedia di config. Jika diaktifkan untuk form publik, harus ditambah ownership/nonce/captcha/rate limit dan tidak boleh memakai akun operator sebagai pemilik tanpa identitas tepercaya. Tanpa itu, publik dapat mengirim data palsu, mengambil/mengubah ownership, dan membebani storage.

## Pengujian

`php artisan test`

Pengujian fokus mencakup root guest, operator edit miliknya, operator ditolak edit milik operator lain, dan admin edit laporan mana pun.

## MySQL

`.env.example` menggunakan MySQL. Untuk pengujian lokal SQLite, set `DB_CONNECTION=sqlite` dan buat `database/database.sqlite`.

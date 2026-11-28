# Monitoring Panel Surya - Modul Input Data

Tugas Pemrograman Web (Form, Session, dan Cookie PHP). Lanjutan modul logika monitoring panel surya.

## Menjalankan (XAMPP, PHP 8.1 atau lebih baru)
1. Salin folder `monitoring_surya_form` ke `C:\xampp\htdocs\`.
2. Start Apache.
3. Buka `http://localhost/monitoring_surya_form/index.php`

Akun latihan: `admin` / `rahasia123`

## Berkas
| Berkas | Tugas |
|---|---|
| `lib.php` | session, CSRF, fungsi logika, validasi, menu |
| `index.php` | daftar data, filter GET, flash |
| `tambah.php` | form POST (perlu login), sticky form, PRG |
| `login.php` / `logout.php` | masuk dan keluar |
| `pengaturan.php` | preferensi ambang daya di cookie |

Data disimpan di session, sehingga kembali ke data awal setelah logout.

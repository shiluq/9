# Monitoring Panel Surya

Modul logika PHP untuk **Tugas Proyek Kelompok Pertemuan 10** - Pemrograman Web,
S1 Teknik Elektro, Universitas Tidar.

Halaman ini menampilkan data monitoring panel surya (tegangan, arus, jam
operasi), menghitung daya tiap panel, menentukan status (OPTIMAL / NORMAL /
RENDAH / PERLU CEK), dan menyajikan ringkasan total daya, rata-rata, nilai
maksimum/minimum, serta jumlah panel OPTIMAL.

---

## Struktur Folder

```
pertemuan10/
├── monitoring_surya.php                      # modul utama
├── README.md                                 # berkas ini
└── PWEB10_KelXX_MonitoringPanelSurya.pdf     # laporan singkat untuk LMS
```

Letakkan folder `pertemuan10/` di root repo kelompok.

---

## Cara Menjalankan

### Opsi A - XAMPP / Laragon
1. Salin folder `pertemuan10` ke `htdocs/` (XAMPP) atau `www/` (Laragon).
2. Jalankan Apache dari panel kontrol.
3. Buka di browser:
   ```
   http://localhost/pertemuan10/monitoring_surya.php
   ```

### Opsi B - PHP Built-in Server
Dari dalam folder `pertemuan10`:
```bash
php -S localhost:8000
```
Buka: `http://localhost:8000/monitoring_surya.php`

### Syarat
- PHP versi **8.0 atau lebih baru** (karena memakai ekspresi `match`).

---

## Parameter URL (`$_GET`)

| Parameter | Tipe   | Default | Keterangan                                   |
|-----------|--------|---------|----------------------------------------------|
| `ambang`  | float  | 200     | Ambang daya minimal (Watt) untuk filter tabel |
| `lokasi`  | string | *(kosong)* | Kata kunci lokasi, dicari dengan `stripos` |

### Contoh URL Uji

1. Tanpa parameter (memakai default):
   ```
   monitoring_surya.php
   ```
2. Filter ambang tinggi + lokasi "Atap":
   ```
   monitoring_surya.php?ambang=250&lokasi=Atap
   ```
3. Filter ambang rendah + lokasi "Gedung":
   ```
   monitoring_surya.php?ambang=180&lokasi=Gedung
   ```

---

## Pemenuhan Syarat Tugas (slide 31)

| Syarat | Lokasi di kode |
|--------|----------------|
| Array multidimensi asosiatif, >= 10 baris | `$panel` (12 baris) |
| if/elseif + switch/match | `statusPanel()` pakai if/elseif, `warnaStatus()` pakai `match` |
| foreach + for/while | `foreach($terfilter)` untuk tabel HTML, `for` isi kolom daya, `while` hitung jumlah OPTIMAL |
| >= 3 fungsi bertipe, 1 nilai default, 1 kembalikan array | `hitungDaya()` default `$arus=1.0`, `statusPanel()`, `ringkasanDaya()` return array, `warnaStatus()` |
| >= 2 fungsi bawaan array | `array_sum`, `array_filter`, `array_column` |
| `$_GET` dengan `??` dan `htmlspecialchars()` | `$ambang` dan `$cari` di bagian input |

---

## Catatan untuk Pertemuan 11

Array `$panel` yang sekarang statis akan diganti sumbernya dengan input form
atau basis data (MySQL). Logika fungsi `statusPanel()`, `hitungDaya()`,
`ringkasanDaya()`, dan `warnaStatus()` tidak perlu diubah - cukup data
masuknya yang dialihkan.

---

## Anggota Kelompok

| No | Nama | NIM | Peran |
|----|------|-----|-------|
| 1  | *(ketua)* | ... | Koordinator & integrasi repo |
| 2  | Shiluq (Ashif Alfaruq) | 2340501135 | Logika PHP & fungsi |
| 3  | *(anggota)* | ... | Data dummy & tampilan tabel |
| 4  | *(anggota)* | ... | Pengujian & dokumentasi |

---

## Lisensi

Berkas ini dibuat untuk keperluan akademik - Mata Kuliah Pemrograman Web,
Pertemuan 10, S1 Teknik Elektro, Universitas Tidar. Dosen pengampu:
Imam Adi Nata, M.Kom.

<?php
// Fungsi bersama: session, keamanan, logika panel surya (modul sebelumnya), validasi
declare(strict_types=1);

session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
session_start();

const LOKASI = ['Atap Gedung A', 'Atap Gedung B', 'Atap Gedung C',
                'Atap Lab Elektro', 'Lapangan Parkir', 'Pos Satpam'];
const PERIKSA = ['bersih' => 'Permukaan bersih', 'kabel' => 'Kabel aman', 'inverter' => 'Inverter normal'];
const STATUS = ['OPTIMAL', 'NORMAL', 'RENDAH', 'PERLU CEK'];

// ---------- Data awal disimpan di session ----------
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
    $awal = [
        ['PV01', 'Atap Gedung A', 36.2, 7.8, 10], ['PV02', 'Atap Gedung A', 35.8, 7.5, 10],
        ['PV03', 'Atap Gedung B', 34.1, 6.9, 9],  ['PV04', 'Atap Gedung B', 33.5, 6.2, 9],
        ['PV05', 'Lapangan Parkir', 37.0, 8.1, 11], ['PV06', 'Lapangan Parkir', 36.5, 7.9, 11],
        ['PV07', 'Atap Lab Elektro', 32.0, 5.4, 8], ['PV08', 'Atap Lab Elektro', 30.2, 4.8, 8],
        ['PV09', 'Atap Gedung C', 35.0, 7.1, 10], ['PV10', 'Atap Gedung C', 28.4, 3.9, 7],
        ['PV11', 'Pos Satpam', 34.8, 6.7, 9],     ['PV12', 'Pos Satpam', 36.9, 7.6, 10],
    ];
    foreach ($awal as [$id, $lokasi, $v, $i, $jam]) {
        $_SESSION['data'][] = ['id' => $id, 'lokasi' => $lokasi, 'tegangan' => $v,
            'arus' => $i, 'jam' => $jam, 'periksa' => array_keys(PERIKSA)];
    }
}

// ---------- Keamanan ----------
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Ambil input sebagai teks; kiriman berbentuk array dianggap kosong
function teks(array $sumber, string $kunci): string
{
    $v = $sumber[$kunci] ?? '';
    return is_string($v) ? trim($v) : '';
}

function tokenCsrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function inputCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
}

function cekCsrf(): void
{
    if (!hash_equals(tokenCsrf(), teks($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Token tidak valid');
    }
}

function wajibLogin(): void
{
    if (!isset($_SESSION['user'])) {
        redirect('login.php');
    }
}

function redirect(string $tujuan): never
{
    header('Location: ' . $tujuan);
    exit;
}

// ---------- Logika dari modul sebelumnya ----------
function hitungDaya(float $tegangan, float $arus = 1.0): float
{
    return round($tegangan * $arus, 2);
}

function statusPanel(float $daya): string
{
    if ($daya >= 280) {
        return 'OPTIMAL';
    } elseif ($daya >= 200) {
        return 'NORMAL';
    } elseif ($daya >= 120) {
        return 'RENDAH';
    }
    return 'PERLU CEK';
}

function warnaStatus(string $status): string
{
    return match ($status) {
        'OPTIMAL'   => '#16a34a',
        'NORMAL'    => '#2563eb',
        'RENDAH'    => '#d97706',
        'PERLU CEK' => '#dc2626',
        default     => '#6b7280',
    };
}

function ringkasanDaya(array $daftarDaya): array
{
    $jumlah = count($daftarDaya);
    $total  = array_sum($daftarDaya);
    return [
        'jumlah' => $jumlah,
        'total'  => round($total, 2),
        'rata'   => $jumlah > 0 ? round($total / $jumlah, 2) : 0,
    ];
}

// ---------- Validasi sisi server ----------
function angka(string $s, float $min, float $maks): float|false
{
    return filter_var(str_replace(',', '.', $s), FILTER_VALIDATE_FLOAT,
        ['options' => ['min_range' => $min, 'max_range' => $maks]]);
}

function validasi(array $in, array $data): array
{
    $err = [];

    $id = strtoupper(teks($in, 'id'));
    if (!preg_match('/^PV\d{2}$/D', $id)) {
        $err['id'] = 'Format ID: PV diikuti 2 angka, misalnya PV13';
    } elseif (in_array($id, array_column($data, 'id'), true)) {
        $err['id'] = 'ID sudah dipakai';
    }

    $lokasi = teks($in, 'lokasi');
    if (!in_array($lokasi, LOKASI, true)) {
        $err['lokasi'] = 'Pilih lokasi dari daftar';
    }

    $tegangan = angka(teks($in, 'tegangan'), 0, 60);
    if ($tegangan === false) {
        $err['tegangan'] = 'Tegangan berupa angka 0 s.d. 60';
    }

    $arus = angka(teks($in, 'arus'), 0, 15);
    if ($arus === false) {
        $err['arus'] = 'Arus berupa angka 0 s.d. 15';
    }

    $jam = filter_var(teks($in, 'jam'), FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 24]]);
    if ($jam === false) {
        $err['jam'] = 'Jam operasi berupa bilangan bulat 0 s.d. 24';
    }

    // Checkbox array: hanya nilai dalam daftar putih
    $kirim = $in['periksa'] ?? [];
    $periksa = is_array($kirim)
        ? array_values(array_intersect(array_keys(PERIKSA), array_filter($kirim, 'is_string')))
        : [];
    if ($periksa === []) {
        $err['periksa'] = 'Centang minimal 1 hasil pemeriksaan';
    }

    return [compact('id', 'lokasi', 'tegangan', 'arus', 'jam', 'periksa'), $err];
}

// ---------- Kerangka tampilan ----------
function kepala(string $judul): void
{
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . e($judul) . '</title><link rel="stylesheet" href="style.css"></head><body>'
        . '<nav><a href="index.php">Data Panel</a><a href="tambah.php">Tambah Data</a>'
        . '<a href="pengaturan.php">Pengaturan</a>';
    if (isset($_SESSION['user'])) {
        echo '<form method="post" action="logout.php">' . inputCsrf()
            . '<button>Logout (' . e($_SESSION['user']) . ')</button></form>';
    } else {
        echo '<a href="login.php">Login</a>';
    }
    echo '</nav><h1>' . e($judul) . '</h1>';
}

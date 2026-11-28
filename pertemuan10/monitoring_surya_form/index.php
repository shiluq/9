<?php
require 'lib.php';

// Preferensi dari cookie tetap divalidasi
$dariCookie = angka(teks($_COOKIE, 'ambang'), 0, 900);
$default    = $dariCookie === false ? 0.0 : $dariCookie;

// Filter GET
$dariGet = angka(teks($_GET, 'ambang'), 0, 900);
$ambang  = $dariGet === false ? $default : $dariGet;
$cari    = teks($_GET, 'lokasi');
$status  = teks($_GET, 'status');
if (!in_array($status, STATUS, true)) {
    $status = 'SEMUA';
}

$data = $_SESSION['data'];
foreach ($data as &$p) {
    $p['daya']   = hitungDaya($p['tegangan'], $p['arus']);
    $p['status'] = statusPanel($p['daya']);
}
unset($p);

$tampil = array_filter($data, fn($p) =>
    $p['daya'] >= $ambang
    && ($cari === '' || stripos($p['lokasi'], $cari) !== false)
    && ($status === 'SEMUA' || $p['status'] === $status));
$ringkas = ringkasanDaya(array_column($tampil, 'daya'));

// Flash message: tampil sekali
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

kepala('Monitoring Panel Surya');
?>
<?php if ($flash): ?><p class="ok"><?= e($flash) ?></p><?php endif; ?>

<form method="get" class="kotak">
  <label>Ambang daya (W) <input name="ambang" value="<?= e((string) $ambang) ?>"></label>
  <label>Lokasi <input name="lokasi" value="<?= e($cari) ?>"></label>
  <label>Status
    <select name="status">
      <?php foreach (['SEMUA', ...STATUS] as $s): ?>
      <option <?= $s === $status ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button>Filter</button>
</form>

<table>
  <tr><th>ID</th><th>Lokasi</th><th>V</th><th>A</th><th>Jam</th><th>Daya (W)</th><th>Status</th><th>Pemeriksaan</th></tr>
  <?php foreach ($tampil as $p): ?>
  <tr>
    <td><?= e($p['id']) ?></td><td><?= e($p['lokasi']) ?></td>
    <td><?= e((string) $p['tegangan']) ?></td><td><?= e((string) $p['arus']) ?></td>
    <td><?= e((string) $p['jam']) ?></td><td><?= $p['daya'] ?></td>
    <td><b style="color:<?= warnaStatus($p['status']) ?>"><?= $p['status'] ?></b></td>
    <td><?= e(implode(', ', array_map(fn($k) => PERIKSA[$k], $p['periksa']))) ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if ($tampil === []): ?><tr><td colspan="8">Tidak ada data yang cocok.</td></tr><?php endif; ?>
</table>
<p><?= count($tampil) ?> dari <?= count($data) ?> data &middot; total <?= $ringkas['total'] ?> W
   &middot; rata-rata <?= $ringkas['rata'] ?> W</p>
</body></html>

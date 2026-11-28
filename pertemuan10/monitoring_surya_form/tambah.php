<?php
require 'lib.php';
wajibLogin();

$err = [];
$nilai = ['id' => '', 'lokasi' => '', 'tegangan' => '', 'arus' => '', 'jam' => '', 'periksa' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    [$bersih, $err] = validasi($_POST, $_SESSION['data']);
    if (!$err) {
        $_SESSION['data'][] = $bersih;
        $_SESSION['flash']  = "Data {$bersih['id']} tersimpan";
        redirect('index.php');                       // pola PRG
    }
    // Sticky form: tampilkan kembali isian pengguna
    foreach (['id', 'lokasi', 'tegangan', 'arus', 'jam'] as $k) {
        $nilai[$k] = teks($_POST, $k);
    }
    $nilai['periksa'] = $bersih['periksa'];
}

kepala('Tambah Data Panel');
$galat = fn(string $k) => isset($err[$k]) ? '<small>' . e($err[$k]) . '</small>' : '';
?>
<form method="post" class="isian" novalidate>
  <?= inputCsrf() ?>
  <label>ID panel <input name="id" value="<?= e($nilai['id']) ?>"></label><?= $galat('id') ?>
  <label>Lokasi
    <select name="lokasi">
      <option value="">-- pilih --</option>
      <?php foreach (LOKASI as $l): ?>
      <option <?= $l === $nilai['lokasi'] ? 'selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach; ?>
    </select>
  </label><?= $galat('lokasi') ?>
  <label>Tegangan (V) <input name="tegangan" value="<?= e($nilai['tegangan']) ?>"></label><?= $galat('tegangan') ?>
  <label>Arus (A) <input name="arus" value="<?= e($nilai['arus']) ?>"></label><?= $galat('arus') ?>
  <label>Jam operasi <input name="jam" value="<?= e($nilai['jam']) ?>"></label><?= $galat('jam') ?>
  <fieldset>
    <legend>Hasil pemeriksaan</legend>
    <?php foreach (PERIKSA as $k => $teksLabel): ?>
    <label><input type="checkbox" name="periksa[]" value="<?= $k ?>"
      <?= in_array($k, $nilai['periksa'], true) ? 'checked' : '' ?>> <?= $teksLabel ?></label>
    <?php endforeach; ?>
  </fieldset><?= $galat('periksa') ?>
  <button>Simpan</button>
</form>
</body></html>

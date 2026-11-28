<?php
require 'lib.php';

$err = '';
$isi = teks($_COOKIE, 'ambang');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $isi = teks($_POST, 'ambang');
    $ambang = angka($isi, 0, 900);
    if ($ambang === false) {
        $err = 'Ambang berupa angka 0 s.d. 900';
    } else {
        setcookie('ambang', (string) $ambang, [
            'expires'  => time() + 30 * 24 * 3600,   // 30 hari
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_SESSION['flash'] = "Ambang bawaan disimpan: $ambang W";
        redirect('index.php');
    }
}

kepala('Pengaturan');
?>
<form method="post" class="isian">
  <?= inputCsrf() ?>
  <label>Ambang daya bawaan (W) <input name="ambang" value="<?= e($isi) ?>"></label>
  <?php if ($err): ?><small><?= e($err) ?></small><?php endif; ?>
  <button>Simpan</button>
</form>
</body></html>

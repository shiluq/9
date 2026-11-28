<?php
require 'lib.php';

// Akun latihan: admin / rahasia123 (yang disimpan hanya hash hasil password_hash)
const AKUN = ['admin' => '$2y$10$qDhJtRoFbV/l7j17vTCWbeXwj3XVHp0I/sQNxw12hOgFg6CUmqLye'];

$pesan = '';
$user  = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $user = teks($_POST, 'user');
    $sandi = is_string($_POST['pass'] ?? null) ? $_POST['pass'] : '';
    if (isset(AKUN[$user]) && password_verify($sandi, AKUN[$user])) {
        session_regenerate_id(true);                 // cegah session fixation
        $_SESSION['user'] = $user;
        unset($_SESSION['csrf']);                    // token baru setelah login
        redirect('tambah.php');
    }
    $pesan = 'Username atau password salah';
}

kepala('Login');
?>
<?php if ($pesan): ?><p class="gagal"><?= e($pesan) ?></p><?php endif; ?>
<form method="post" class="isian">
  <?= inputCsrf() ?>
  <label>Username <input name="user" value="<?= e($user) ?>" required></label>
  <label>Password <input type="password" name="pass" required></label>
  <button>Masuk</button>
</form>
</body></html>

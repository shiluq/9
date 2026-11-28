<?php
require 'lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
cekCsrf();
$_SESSION = [];
session_destroy();
setcookie(session_name(), '', time() - 3600, '/');
redirect('index.php');

<?php
require __DIR__ . '/../src/baslat.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $_SESSION = [];
    session_destroy();
}
yonlendir('giris.php');

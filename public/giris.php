<?php
require __DIR__ . '/../src/baslat.php';

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    foreach (veri_oku(veri_yolu('kullanicilar')) as $k) {
        if ($k['ad'] === post('ad') && password_verify((string) ($_POST['sifre'] ?? ''), $k['sifre'])) {
            session_regenerate_id(true);
            $_SESSION['kullanici'] = $k['ad'];
            yonlendir('index.php');
        }
    }
    $hata = 'Kullanıcı adı veya şifre hatalı.';
}

sayfa_basi('Görevli girişi');
if (get('kayit')) echo '<p class="basari">Kayıt tamam, şimdi giriş yapabilirsiniz.</p>';
if ($hata) echo '<p class="hata">' . e($hata) . '</p>';
?>
<form method="post" class="kutu">
    <?= csrf_alani() ?>
    <label>Kullanıcı adı <input name="ad" required></label>
    <label>Şifre <input type="password" name="sifre" required></label>
    <button>Giriş yap</button>
    <a href="kayit.php">Yeni görevli kaydı</a>
</form>
<?php sayfa_sonu();

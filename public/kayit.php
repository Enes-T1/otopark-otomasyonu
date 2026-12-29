<?php
require __DIR__ . '/../src/baslat.php';

$hata = '';
$ad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $ad = post('ad');
    $sifre = (string) ($_POST['sifre'] ?? '');
    $kullanicilar = veri_oku(veri_yolu('kullanicilar'));
    $eksik = sifre_eksikleri($sifre);

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $ad)) {
        $hata = 'Kullanıcı adı 3-20 karakter olmalı (harf, rakam, alt çizgi).';
    } elseif (in_array(strtolower($ad), array_map('strtolower', array_column($kullanicilar, 'ad')), true)) {
        $hata = 'Bu kullanıcı adı alınmış.';
    } elseif ($eksik) {
        $hata = 'Şifre zayıf. Eksikler: ' . implode(', ', $eksik);
    } elseif ($sifre !== ($_POST['sifre2'] ?? '')) {
        $hata = 'Şifreler aynı değil.';
    } else {
        // Şifre düz metin olarak değil, özetlenerek (hash) saklanır
        $kullanicilar[] = ['ad' => $ad, 'sifre' => password_hash($sifre, PASSWORD_DEFAULT)];
        veri_yaz(veri_yolu('kullanicilar'), $kullanicilar);
        yonlendir('giris.php?kayit=1');
    }
}

sayfa_basi('Görevli kaydı');
if ($hata) echo '<p class="hata">' . e($hata) . '</p>';
?>
<form method="post" class="kutu">
    <?= csrf_alani() ?>
    <label>Kullanıcı adı <input name="ad" value="<?= e($ad) ?>" required></label>
    <label>Şifre <input type="password" name="sifre" required></label>
    <small>En az 8 karakter, bir büyük harf, bir küçük harf ve bir rakam.</small>
    <label>Şifre (tekrar) <input type="password" name="sifre2" required></label>
    <button>Kayıt ol</button>
    <a href="giris.php">Zaten hesabım var</a>
</form>
<?php sayfa_sonu();

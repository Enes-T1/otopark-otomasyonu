<?php
require __DIR__ . '/../src/baslat.php';
giris_zorunlu();

$iceridekiler = veri_oku(veri_yolu('iceridekiler'));
$plaka = get('plaka');
$arac = null;
foreach ($iceridekiler as $sira => $a) {
    if ($a['plaka'] === $plaka) {
        $arac = $a;
        $aracSirasi = $sira;
    }
}
if ($arac === null) {
    yonlendir('index.php');
}

// Çıkış zamanı: önce formdan, yoksa adresten, o da yoksa şu an
$metin = post('cikis') ?: get('cikis') ?: date('Y-m-d\TH:i');
$cikis = zaman_coz($metin);
$hata = '';
$hesap = null;

if ($cikis === null || $cikis < $arac['giris']) {
    $hata = 'Çıkış zamanı giriş zamanından önce olamaz.';
} else {
    $hesap = ucret_hesapla($arac['giris'], $cikis);
}

// Ödeme alındı: aracı içeriden sil, ödeme kayıtlarına ekle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $hesap !== null) {
    csrf_kontrol();
    $gecmis = veri_oku(veri_yolu('gecmis'));
    $gecmis[] = [
        'plaka' => $arac['plaka'],
        'giris' => $arac['giris'],
        'cikis' => $cikis,
        'ucret' => $hesap['toplam'],
        'gorevli' => $_SESSION['kullanici'],
    ];
    veri_yaz(veri_yolu('gecmis'), $gecmis);
    unset($iceridekiler[$aracSirasi]);
    veri_yaz(veri_yolu('iceridekiler'), $iceridekiler);
    yonlendir('gecmis.php');
}

sayfa_basi('Çıkış: ' . $arac['plaka']);
?>
<form method="get" class="satir">
    <input type="hidden" name="plaka" value="<?= e($arac['plaka']) ?>">
    <label>Çıkış zamanı <input type="datetime-local" name="cikis" value="<?= e($metin) ?>" required></label>
    <button>Yeniden hesapla</button>
</form>

<div class="hizli">
    <span>Girişten ne kadar sonra çıktı?</span>
    <?php foreach ([15 => '15 dk', 60 => '1 saat', 90 => '1,5 saat', 180 => '3 saat'] as $dk => $yazi): ?>
    <a href="cikis.php?plaka=<?= urlencode($arac['plaka']) ?>&amp;cikis=<?= urlencode(date('Y-m-d\TH:i', $arac['giris'] + $dk * 60)) ?>"><?= $yazi ?></a>
    <?php endforeach; ?>
</div>

<?php if ($hata): ?>
    <p class="hata"><?= e($hata) ?></p>
<?php else: ?>
    <p>Giriş: <b><?= date('d.m.Y H:i', $arac['giris']) ?></b> &middot;
       Çıkış: <b><?= date('d.m.Y H:i', $cikis) ?></b> &middot;
       Süre: <b><?= intdiv($hesap['sure'], 60) ?> saat <?= $hesap['sure'] % 60 ?> dakika</b></p>
    <table>
        <tr><th>Saat aralığı</th><th>Tarife</th><th>Ücret</th></tr>
        <?php foreach ($hesap['dokum'] as $d): ?>
        <tr><td><?= e($d['aralik']) ?></td><td><?= e($d['tur']) ?></td><td><?= $d['ucret'] ?> TL</td></tr>
        <?php endforeach; ?>
        <?php if (!$hesap['dokum']): ?><tr><td colspan="3">İlk 15 dakika ücretsiz.</td></tr><?php endif; ?>
    </table>
    <p class="toplam">Toplam: <?= $hesap['toplam'] ?> TL</p>
    <form method="post">
        <?= csrf_alani() ?>
        <input type="hidden" name="cikis" value="<?= e($metin) ?>">
        <button>Ödeme alındı, çıkışı kaydet</button>
    </form>
<?php endif; ?>
<?php sayfa_sonu();

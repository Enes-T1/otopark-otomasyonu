<?php
require __DIR__ . '/../src/baslat.php';
giris_zorunlu();

$iceridekiler = veri_oku(veri_yolu('iceridekiler'));
$hata = '';

// Araç girişi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol();
    $plaka = plaka_duzenle(post('plaka'));
    $giris = zaman_coz(post('giris'));

    if ($plaka === '') {
        $hata = 'Geçerli bir plaka yazın. Örnek: 16 BUR 123';
    } elseif ($giris === null || $giris > time() + 60) {
        $hata = 'Giriş saati geçersiz veya ileri bir zaman.';
    } elseif (in_array($plaka, array_column($iceridekiler, 'plaka'), true)) {
        $hata = 'Bu araç zaten içeride.';
    } elseif (count($iceridekiler) >= KAPASITE) {
        $hata = 'Otopark dolu.';
    } else {
        $iceridekiler[] = ['plaka' => $plaka, 'giris' => $giris];
        veri_yaz(veri_yolu('iceridekiler'), $iceridekiler);
        yonlendir('index.php');
    }
}

$sirala = in_array(get('sirala'), ['plaka', 'giris'], true) ? get('sirala') : 'giris';
$yon = get('yon') === 'artan' ? 'artan' : 'azalan';
$liste = sirala(plaka_ara($iceridekiler, get('ara')), $sirala, $yon);

sayfa_basi('Otopark durumu');
?>
<div class="sayaclar">
    <div>İçerideki araç<b><?= count($iceridekiler) ?></b></div>
    <div>Boş yer<b><?= KAPASITE - count($iceridekiler) ?></b></div>
    <div>Kapasite<b><?= KAPASITE ?></b></div>
</div>

<h2>Araç girişi</h2>
<?php if ($hata) echo '<p class="hata">' . e($hata) . '</p>'; ?>
<form method="post" class="satir">
    <?= csrf_alani() ?>
    <label>Plaka <input name="plaka" placeholder="16 BUR 123" required></label>
    <label>Giriş zamanı <input type="datetime-local" name="giris" value="<?= date('Y-m-d\TH:i') ?>" required></label>
    <button>Kaydet</button>
</form>

<h2>İçerideki araçlar</h2>
<form method="get" class="satir">
    <label>Plaka ara <input name="ara" value="<?= e(get('ara')) ?>"></label>
    <label>Sırala
        <select name="sirala">
            <option value="giris" <?= $sirala === 'giris' ? 'selected' : '' ?>>Giriş zamanı</option>
            <option value="plaka" <?= $sirala === 'plaka' ? 'selected' : '' ?>>Plaka</option>
        </select>
    </label>
    <label>Yön
        <select name="yon">
            <option value="azalan">Azalan</option>
            <option value="artan" <?= $yon === 'artan' ? 'selected' : '' ?>>Artan</option>
        </select>
    </label>
    <button>Uygula</button>
</form>

<table>
    <tr><th>Plaka</th><th>Giriş</th><th>Çıkış işlemi</th></tr>
    <?php foreach ($liste as $arac): ?>
    <tr>
        <td><?= e($arac['plaka']) ?></td>
        <td><?= date('d.m.Y H:i', $arac['giris']) ?></td>
        <td><a href="cikis.php?plaka=<?= urlencode($arac['plaka']) ?>">Araç çıkışı / ücret</a></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$liste): ?><tr><td colspan="3">Araç bulunamadı.</td></tr><?php endif; ?>
</table>
<?php sayfa_sonu();

<?php
require __DIR__ . '/../src/baslat.php';
giris_zorunlu();

$sirala = in_array(get('sirala'), ['plaka', 'cikis', 'ucret'], true) ? get('sirala') : 'cikis';
$yon = get('yon') === 'artan' ? 'artan' : 'azalan';
$liste = sirala(plaka_ara(veri_oku(veri_yolu('gecmis')), get('ara')), $sirala, $yon);

sayfa_basi('Ödeme kayıtları');
?>
<form method="get" class="satir">
    <label>Plaka ara <input name="ara" value="<?= e(get('ara')) ?>"></label>
    <label>Sırala
        <select name="sirala">
            <?php foreach (['cikis' => 'Çıkış zamanı', 'plaka' => 'Plaka', 'ucret' => 'Ücret'] as $deger => $ad): ?>
            <option value="<?= $deger ?>" <?= $sirala === $deger ? 'selected' : '' ?>><?= $ad ?></option>
            <?php endforeach; ?>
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
    <tr><th>Plaka</th><th>Giriş</th><th>Çıkış</th><th>Ücret</th><th>Görevli</th></tr>
    <?php foreach ($liste as $k): ?>
    <tr>
        <td><?= e($k['plaka']) ?></td>
        <td><?= date('d.m.Y H:i', $k['giris']) ?></td>
        <td><?= date('d.m.Y H:i', $k['cikis']) ?></td>
        <td><?= (int) $k['ucret'] ?> TL</td>
        <td><?= e($k['gorevli']) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$liste): ?><tr><td colspan="5">Kayıt yok.</td></tr><?php endif; ?>
</table>
<p class="toplam">Listelenen toplam: <?= array_sum(array_column($liste, 'ucret')) ?> TL</p>
<?php sayfa_sonu();

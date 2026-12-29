<?php
// Çalıştırmak için: php tests/test.php
date_default_timezone_set('Europe/Istanbul');
require __DIR__ . '/../src/fonksiyonlar.php';
require __DIR__ . '/../src/ucret.php';

$basarisiz = 0;
function kontrol(string $ad, $beklenen, $gelen): void
{
    global $basarisiz;
    if ($beklenen === $gelen) {
        echo "GEÇTİ  $ad\n";
    } else {
        $basarisiz++;
        echo "KALDI  $ad (beklenen: " . var_export($beklenen, true) . ", gelen: " . var_export($gelen, true) . ")\n";
    }
}

function ucret(string $giris, string $cikis): int
{
    return ucret_hesapla(strtotime("2026-12-29 $giris"), strtotime($cikis[0] === '+' ? "2026-12-30 " . substr($cikis, 1) : "2026-12-29 $cikis"))['toplam'];
}

kontrol('15 dakika ücretsiz', 0, ucret('10:00', '10:15'));
kontrol('16 dakika ilk saat', 60, ucret('10:00', '10:16'));
kontrol('Tam 1 saat', 60, ucret('10:00', '11:00'));
kontrol('61 dakika', 100, ucret('10:00', '11:01'));
kontrol('Örnek: 09:40 - 12:10', 140, ucret('09:40', '12:10'));
kontrol('Gece 2 saat', 50, ucret('22:00', '+00:00'));
kontrol('Gündüzden geceye', 85, ucret('21:00', '23:00'));
kontrol('Geceden sabaha', 65, ucret('07:00', '09:00'));
kontrol('Plaka düzenleme', '16 BUR 123', plaka_duzenle('16bur123'));
kontrol('Hatalı plaka', '', plaka_duzenle('merhaba'));
kontrol('Zayıf şifre', 3, count(sifre_eksikleri('abc')));
kontrol('Güçlü şifre', [], sifre_eksikleri('Bursa2026'));

$ornek = [['plaka' => '34 AB 12', 'giris' => 2], ['plaka' => '16 BUR 123', 'giris' => 1]];
kontrol('Arama', '16 BUR 123', plaka_ara($ornek, 'bur')[0]['plaka']);
kontrol('Sıralama', '16 BUR 123', sirala($ornek, 'giris', 'artan')[0]['plaka']);

echo $basarisiz === 0 ? "\nTüm testler geçti.\n" : "\n$basarisiz test başarısız.\n";
exit($basarisiz === 0 ? 0 : 1);

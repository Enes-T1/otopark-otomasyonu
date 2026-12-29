<?php
// Ücret hesaplama kuralları (saatler dakikaya çevrilerek hesaplanır)

const UCRETSIZ_DAKIKA = 15;
const ILK_SAAT_UCRETI = 60;
const SONRAKI_SAAT_UCRETI = 40;
const GECE_SAAT_UCRETI = 25;
const GECE_BASLANGIC = 22 * 60; // 22:00
const GECE_BITIS = 8 * 60;      // 08:00

function gece_mi(int $zaman): bool
{
    $dakika = (int) date('H', $zaman) * 60 + (int) date('i', $zaman);
    return $dakika >= GECE_BASLANGIC || $dakika < GECE_BITIS;
}

/**
 * Giriş ve çıkış zamanına göre ücreti ve hesap dökümünü döndürür.
 * Süre, girişten itibaren 1 saatlik dilimlere bölünür. Başlayan her dilim
 * tam sayılır ve dilimin BAŞLADIĞI saate göre fiyatlanır.
 */
function ucret_hesapla(int $giris, int $cikis): array
{
    if ($cikis < $giris) {
        throw new InvalidArgumentException('Çıkış saati giriş saatinden önce olamaz.');
    }

    $sure = intdiv($cikis - $giris, 60);
    $sonuc = ['sure' => $sure, 'toplam' => 0, 'dokum' => []];

    if ($sure <= UCRETSIZ_DAKIKA) {
        return $sonuc;
    }

    $dilimSayisi = (int) ceil($sure / 60);
    for ($i = 0; $i < $dilimSayisi; $i++) {
        $baslangic = $giris + $i * 3600;
        if (gece_mi($baslangic)) {
            $ucret = GECE_SAAT_UCRETI;
            $tur = 'Gece tarifesi';
        } elseif ($i === 0) {
            $ucret = ILK_SAAT_UCRETI;
            $tur = 'İlk saat';
        } else {
            $ucret = SONRAKI_SAAT_UCRETI;
            $tur = 'Sonraki saat';
        }
        $sonuc['dokum'][] = [
            'aralik' => date('d.m H:i', $baslangic) . ' - ' . date('d.m H:i', min($baslangic + 3600, $cikis)),
            'tur' => $tur,
            'ucret' => $ucret,
        ];
        $sonuc['toplam'] += $ucret;
    }

    return $sonuc;
}

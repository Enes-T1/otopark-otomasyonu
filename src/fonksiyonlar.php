<?php
// Ortak fonksiyonlar: dosya işlemleri, doğrulama, arama ve sıralama

const KAPASITE = 120;

// JSON dosyasını dizi olarak okur. Dosya yoksa boş dizi döner.
function veri_oku(string $dosya): array
{
    if (!file_exists($dosya)) {
        return [];
    }
    $veri = json_decode(file_get_contents($dosya), true);
    return is_array($veri) ? $veri : [];
}

function veri_yaz(string $dosya, array $veri): void
{
    $json = json_encode(array_values($veri), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if (file_put_contents($dosya, $json, LOCK_EX) === false) {
        throw new RuntimeException('Veri dosyası yazılamadı.');
    }
}

function veri_yolu(string $ad): string
{
    return __DIR__ . '/../data/' . $ad . '.json';
}

// "16 bur 123" -> "16 BUR 123"
function plaka_duzenle(string $plaka): string
{
    $plaka = strtoupper(preg_replace('/\s+/', '', $plaka));
    if (preg_match('/^(\d{2})([A-Z]{1,3})(\d{2,4})$/', $plaka, $p)) {
        return "$p[1] $p[2] $p[3]";
    }
    return '';
}

// Kullanıcıları okur. Deneme için hazır "admin" hesabı yoksa ekler.
function kullanicilari_oku(): array
{
    $kullanicilar = veri_oku(veri_yolu('kullanicilar'));
    if (!in_array('admin', array_map('strtolower', array_column($kullanicilar, 'ad')), true)) {
        $kullanicilar[] = ['ad' => 'admin', 'sifre' => password_hash('Admin2026', PASSWORD_DEFAULT)];
        veri_yaz(veri_yolu('kullanicilar'), $kullanicilar);
    }
    return $kullanicilar;
}

// Şifre gücü: eksik kalan kuralların listesini döndürür (boşsa şifre güçlüdür)
function sifre_eksikleri(string $sifre): array
{
    $eksik = [];
    if (strlen($sifre) < 8) $eksik[] = 'en az 8 karakter';
    if (!preg_match('/[A-Z]/', $sifre)) $eksik[] = 'bir büyük harf';
    if (!preg_match('/[a-z]/', $sifre)) $eksik[] = 'bir küçük harf';
    if (!preg_match('/\d/', $sifre)) $eksik[] = 'bir rakam';
    return $eksik;
}

// Plakaya göre arama (boşluk ve büyük/küçük harf fark etmez)
function plaka_ara(array $kayitlar, string $aranan): array
{
    $aranan = strtoupper(str_replace(' ', '', $aranan));
    if ($aranan === '') {
        return $kayitlar;
    }
    return array_values(array_filter($kayitlar, function ($k) use ($aranan) {
        return str_contains(str_replace(' ', '', $k['plaka']), $aranan);
    }));
}

function sirala(array $kayitlar, string $alan, string $yon): array
{
    usort($kayitlar, function ($a, $b) use ($alan, $yon) {
        $sonuc = ($a[$alan] ?? 0) <=> ($b[$alan] ?? 0);
        return $yon === 'azalan' ? -$sonuc : $sonuc;
    });
    return $kayitlar;
}

// Formdaki "2026-12-29T09:40" değerini zamana çevirir, hatalıysa null
function zaman_coz(string $deger): ?int
{
    $t = DateTime::createFromFormat('!Y-m-d\TH:i', $deger);
    return ($t && $t->format('Y-m-d\TH:i') === $deger) ? $t->getTimestamp() : null;
}

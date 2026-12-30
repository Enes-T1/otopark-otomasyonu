# Yeşil Bursa Otoparkı

Programlamanın Temelleri dersi için PHP ile yazılmış basit otopark uygulaması.
120 araçlık bir şehir merkezi otoparkında kasadaki görevli, araç giriş-çıkışlarını kaydeder
ve ücreti dökümüyle birlikte görür.

## Özellikler
- Plaka ve giriş saati kaydı, çıkışta otomatik ücret hesabı
- İçerideki araç ve boş yer sayısı
- Görevli kaydı (şifre gücü kontrolü) ve giriş
- Plaka arama ve sıralama
- Ödeme kayıtları (JSON dosyalarında kalıcı)
- Testler

## Çalıştırma
PHP 8.0 veya üstü gerekir. Proje klasöründe:

    php -S localhost:8000 -t public

Tarayıcıda `http://localhost:8000` adresini açın (port engelliyse 8080 kullanın).

Deneme hesabı: kullanıcı adı `admin`, şifre `Admin2026`. Yalnızca ders denemesi içindir.

Testler:

    php tests/test.php

## Tarife
| Süre | Ücret |
|---|---|
| 0-15 dakika | Ücretsiz |
| 15 dakika - 1 saat | 60 TL |
| Sonraki her saat | 40 TL |
| 22:00-08:00 arası, saat başı | 25 TL |

**Kabul:** Süre girişten itibaren 1 saatlik dilimlere bölünür. Başlayan dilim tam sayılır ve
dilimin başladığı saate göre gündüz ya da gece ücreti uygulanır. 15 dakikayı aşan araçta
ücretsiz süre toplamdan düşülmez.

## Ücretsiz PHP sunucusunda yayınlama
GitHub Pages PHP çalıştırmaz. Proje dosyalarının tamamını sunucunun `htdocs` klasörüne yükleyin.
Kökteki `index.php` giriş sayfasına yönlendirir; `.htaccess` dosyaları `src`, `data` ve `tests`
klasörlerine tarayıcıdan erişimi kapatır.

## Klasörler
- `public/` tarayıcıdan açılan sayfalar
- `src/` fonksiyonlar ve ücret hesabı
- `data/` kayıt dosyaları (GitHub'a yüklenmez)
- `tests/` testler

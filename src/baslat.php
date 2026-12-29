<?php
// Her sayfanın başında çalışır: oturum, güvenlik ve sayfa şablonu

date_default_timezone_set('Europe/Istanbul');
session_start();

require __DIR__ . '/fonksiyonlar.php';
require __DIR__ . '/ucret.php';

// Ekrana yazarken HTML kodlarını etkisizleştirir
function e($metin): string
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function yonlendir(string $adres): void
{
    header('Location: ' . $adres);
    exit;
}

// Giriş yapmamış kullanıcıyı giriş sayfasına gönderir
function giris_zorunlu(): void
{
    if (empty($_SESSION['kullanici'])) {
        yonlendir('giris.php');
    }
}

// Formların sahte isteklere karşı korunması (CSRF)
function csrf_alani(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_kontrol(): void
{
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Geçersiz istek. Sayfayı yenileyip tekrar deneyin.');
    }
}

function post(string $ad): string
{
    return is_string($_POST[$ad] ?? null) ? trim($_POST[$ad]) : '';
}

function get(string $ad): string
{
    return is_string($_GET[$ad] ?? null) ? trim($_GET[$ad]) : '';
}

function sayfa_basi(string $baslik): void
{
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($baslik) . ' - Yeşil Bursa Otoparkı</title>';
    echo '<link rel="stylesheet" href="stil.css"></head><body>';
    echo '<header><strong>Yeşil Bursa Otoparkı</strong>';
    if (!empty($_SESSION['kullanici'])) {
        echo '<nav><a href="index.php">Otopark</a><a href="gecmis.php">Ödeme kayıtları</a>';
        echo '<form method="post" action="oturum_kapat.php">' . csrf_alani();
        echo '<button>Oturumu kapat (' . e($_SESSION['kullanici']) . ')</button></form></nav>';
    }
    $sinif = empty($_SESSION['kullanici']) ? ' class="orta"' : '';
    echo '</header><main' . $sinif . '><h1>' . e($baslik) . '</h1>';
}

function sayfa_sonu(): void
{
    echo '</main></body></html>';
}

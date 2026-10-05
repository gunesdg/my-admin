<?php
// --- Oturum ---
if (session_status() === PHP_SESSION_NONE && !headers_sent() && PHP_SAPI !== 'cli') {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Europe/Istanbul');

// --- Bildirimler (SweetAlert) ---
function flash(string $tip, string $mesaj): void
{
    $_SESSION['flash'] = ['tip' => $tip, 'mesaj' => $mesaj];
}

function pull_flash(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

function js_json($deger): string
{
    return json_encode(
        $deger,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
    );
}

// --- CSRF koruması ---
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_kontrol(): bool
{
    $gelen = $_POST['csrf'] ?? '';
    return is_string($gelen) && hash_equals($_SESSION['csrf'] ?? '', $gelen);
}

// --- Durum ve öncelik listeleri: [görünen ad, etiket rengi] ---
const DURUMLAR = [
    'yapilacak'    => ['Yapılacak',    'label-default'],
    'devam_ediyor' => ['Devam ediyor', 'label-primary'],
    'tamamlandi'   => ['Tamamlandı',   'label-success'],
];
const ONCELIKLER = [
    'yuksek' => ['Yüksek', 'label-danger'],
    'orta'   => ['Orta',   'label-warning'],
    'dusuk'  => ['Düşük',  'label-info'],
];

// --- Yardımcılar ---
function bugun(): string
{
    return date('Y-m-d');
}

function tarih_gecerli(string $t): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d !== false && $d->format('Y-m-d') === $t;
}

function metin_uzunluk(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
}

function post_metin(string $anahtar): string
{
    $v = $_POST[$anahtar] ?? '';
    return is_string($v) ? trim($v) : '';
}

function get_metin(string $anahtar): string
{
    $v = $_GET[$anahtar] ?? '';
    return is_string($v) ? trim($v) : '';
}
<?php
declare(strict_types=1);
const CSP = "default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";
ini_set('display_errors', '0');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Content-Security-Policy: ' . CSP);
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

function lang(): string {
    $l = $_GET['lang'] ?? 'en';
    return in_array($l, ['kk', 'ru', 'en'], true) ? $l : 'en';
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function logged_in(): bool {
    if (empty($_SESSION['user'])) return false;
    if (time() - ($_SESSION['seen'] ?? 0) > 900) { $_SESSION = []; return false; } // 15 minutes idle
    $_SESSION['seen'] = time();
    return true;
}
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_ok(): bool { return is_string($_POST['csrf'] ?? null) && hash_equals(csrf(), $_POST['csrf']); }

/**
 * Reserves one sign-in attempt for this IP address under a single lock, so parallel
 * requests cannot pass the limit. Returns false if blocked or the record cannot be used.
 * $clear removes the record after a successful sign-in.
 */
function attempt(bool $clear = false): bool {
    $f = @fopen(__DIR__ . '/private/attempts.json', 'c+');
    if ($f === false || !flock($f, LOCK_EX)) return false;
    $all = json_decode((string) stream_get_contents($f), true) ?: [];
    $now = time();
    foreach ($all as $k => $times) {
        $all[$k] = array_values(array_filter($times, fn($t) => $now - $t < 900));
        if (!$all[$k]) unset($all[$k]);
    }
    $key = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
    $allowed = true;
    if ($clear) unset($all[$key]);
    elseif (count($all[$key] ?? []) >= 5) $allowed = false;
    else $all[$key][] = $now;
    ftruncate($f, 0); rewind($f);
    $saved = fwrite($f, json_encode($all)) !== false;
    fclose($f);
    return $allowed && $saved;
}

function page_top(string $lang, string $title, string $self): void {
    echo '<!doctype html><html lang="' . $lang . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<meta name="robots" content="noindex"><meta name="description" content="' . e($title) . '"><title>' . e($title) . '</title><link rel="icon" href="data:,"><link rel="stylesheet" href="styles.css"></head><body>'
        . '<header><div class="wrap bar"><a class="logo" href="index.php?lang=' . $lang . '">Inzhu</a><div class="langs">';
    foreach (['kk' => 'ҚАЗ', 'ru' => 'РУС', 'en' => 'EN'] as $code => $label) {
        echo '<a href="' . $self . '?lang=' . $code . '" lang="' . $code . '"' . ($code === $lang ? ' aria-current="true"' : '') . '>' . $label . '</a>';
    }
    echo '</div></div></header><main class="wrap">';
}

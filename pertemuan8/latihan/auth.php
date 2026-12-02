<?php
require_once __DIR__ . '/session_init.php';

const IDLE_LIMIT    = 120;   // Latihan 4: idle timeout 2 menit
const ABSOLUT_LIMIT = 3600;  // batas total 1 jam sejak login

function keluar(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function wajibLogin(): void {
    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }
    // Fingerprint sederhana (hash User-Agent)
    $fp = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    if (!hash_equals($_SESSION['fp'] ?? '', $fp)) {
        keluar();
        header("Location: login.php?expired=fp");
        exit();
    }
    // Timeout idle + absolut
    if (time() - ($_SESSION['last'] ?? 0) > IDLE_LIMIT ||
        time() - ($_SESSION['login_at'] ?? 0) > ABSOLUT_LIMIT) {
        keluar();
        header("Location: login.php?expired=1");
        exit();
    }
    $_SESSION['last'] = time();   
}

function wajibRole(array $boleh): void {
    wajibLogin();
    if (!in_array($_SESSION['role'] ?? '', $boleh, true)) {
        http_response_code(403);
        exit("403 - Akses ditolak");
    }
}

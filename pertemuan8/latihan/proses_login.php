<?php
require 'session_init.php';
require 'koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$st = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$st->bind_param("s", $username);
$st->execute();
$u = $st->get_result()->fetch_assoc();

if ($u && password_verify($password, $u['password'])) {
    session_regenerate_id(true);               // cegah session fixation
    $_SESSION['login']    = true;
    $_SESSION['user']     = $u['username'];
    $_SESSION['role']     = $u['role'];        // role disimpan di session, bukan cookie
    $_SESSION['login_at'] = time();
    $_SESSION['last']     = time();
    $_SESSION['fp']       = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    header("Location: beranda.php");
    exit();
}

$_SESSION['flash'] = "Username atau password salah";
header("Location: login.php");
exit();

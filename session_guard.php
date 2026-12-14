<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const TIMEOUT = 900;

// Semak sama ada pengguna sudah login
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Semak tamat masa sesi
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > TIMEOUT) {

    session_unset();
    session_destroy();

    header('Location: login.php?expired=1');
    exit;
}

// Kemas kini masa aktiviti terakhir
$_SESSION['last_activity'] = time();
<?php
declare(strict_types=1);

require_once 'helpers.php';
require 'session_guard.php';

$title = 'Dashboard';
require 'header.php';
?>

<h3 class="mb-4">Dashboard</h3>

<div class="alert alert-success">
    Log masuk berjaya!
</div>

<p>
    Selamat datang,
    <strong><?= \Dfp40443\e($_SESSION['user']['name']) ?></strong>
</p>

<p>Email: <?= \Dfp40443\e($_SESSION['user']['email']) ?></p>

<a href="logout.php" class="btn btn-danger w-100">
    Log Keluar
</a>

<?php require 'footer.php'; ?>
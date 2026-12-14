<?php
declare(strict_types=1);

require_once 'helpers.php';

session_start();

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$title = 'Log Masuk';
$error = '';

if (isset($_GET['expired'])) {
    $error = 'Sesi anda telah tamat. Sila log masuk semula.';
}

require 'header.php';
?>

<h3 class="text-center mb-4">Sistem Log Masuk</h3>

<?php if ($error): ?>
    <?= \Dfp40443\alert($error) ?>
<?php endif; ?>

<form action="login_action.php" method="POST">

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        Log Masuk
    </button>

</form>

<?php require 'footer.php'; ?>
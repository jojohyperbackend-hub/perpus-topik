<?php
require_once __DIR__ . '/../config/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi';
    } else {

        // ==============================
        // LOGIN PENJAGA
        // ==============================
        if (
            $username === ADMIN_USERNAME &&
            $password === ADMIN_PASSWORD
        ) {
            $_SESSION['role'] = 'penjaga';
            $_SESSION['username'] = $username;

            header('Location: ../admin/dashboard.php');
            exit;
        }

        // ==============================
        // LOGIN PENGUNJUNG (BEBAS)
        // ==============================
        $_SESSION['role'] = 'pengunjung';
        $_SESSION['username'] = $username;

        header('Location: ../visitor/submit.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Perpus Topik</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm" style="width: 360px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Login Perpustakaan</h4>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <hr>

            <p class="text-muted small mb-0 text-center">
                Pengunjung: bebas login<br>
                Penjaga: akun khusus
            </p>
        </div>
    </div>
</div>

</body>
</html>

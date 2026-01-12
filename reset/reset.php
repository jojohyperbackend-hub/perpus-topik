<?php
require_once __DIR__ . '/../config/config.php';

// ==============================
// ROLE GUARD (PENJAGA SAJA)
// ==============================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjaga') {
    header('Location: ../auth/login.php');
    exit;
}

$done = false;

// ==============================
// PROSES RESET
// ==============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_query($conn, "TRUNCATE TABLE topics");
    $done = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Data | Perpus</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm" style="width: 420px;">
        <div class="card-body text-center">

            <?php if ($done): ?>
                <h5 class="text-success mb-3">Data Berhasil Direset</h5>
                <a href="../admin/dashboard.php" class="btn btn-primary btn-sm">
                    Kembali ke Dashboard
                </a>
            <?php else: ?>
                <h5 class="mb-3 text-danger">Reset Data Bulanan</h5>

                <p class="text-muted small">
                    Semua data topik akan dihapus.<br>
                    Tindakan ini tidak bisa dibatalkan.
                </p>

                <form method="post">
                    <button type="submit" class="btn btn-danger">
                        Ya, Reset Sekarang
                    </button>
                </form>

                <div class="mt-3">
                    <a href="../admin/dashboard.php" class="btn btn-secondary btn-sm">
                        Batal
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>

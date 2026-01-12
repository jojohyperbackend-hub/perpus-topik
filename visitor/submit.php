<?php
require_once __DIR__ . '/../config/config.php';

// ==============================
// ROLE GUARD (HANYA PENGUNJUNG)
// ==============================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pengunjung') {
    header('Location: ../auth/login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $topic = trim($_POST['topic'] ?? '');

    if ($topic === '') {
        $message = 'Topik tidak boleh kosong';
    } else {
        // ==============================
        // CEK APAKAH TOPIK SUDAH ADA
        // ==============================
        $check = mysqli_prepare(
            $conn,
            "SELECT id, count FROM topics WHERE topic = ?"
        );
        mysqli_stmt_bind_param($check, 's', $topic);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);

        if ($row = mysqli_fetch_assoc($result)) {
            // ==============================
            // TOPIK SUDAH ADA → COUNT +1
            // ==============================
            $update = mysqli_prepare(
                $conn,
                "UPDATE topics 
                 SET count = count + 1, last_searched = NOW() 
                 WHERE id = ?"
            );
            mysqli_stmt_bind_param($update, 'i', $row['id']);
            mysqli_stmt_execute($update);
        } else {
            // ==============================
            // TOPIK BARU → INSERT
            // ==============================
            $insert = mysqli_prepare(
                $conn,
                "INSERT INTO topics (topic, count, last_searched) 
                 VALUES (?, 1, NOW())"
            );
            mysqli_stmt_bind_param($insert, 's', $topic);
            mysqli_stmt_execute($insert);
        }

        $message = 'Topik berhasil dikirim';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Submit Topik | Perpus</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm" style="width: 420px;">
        <div class="card-body">
            <h4 class="mb-3 text-center">Cari Topik Bacaan</h4>

            <p class="text-muted small text-center">
                Masukkan topik yang ingin Anda cari.<br>
                Kami tidak menyimpan data pribadi.
            </p>

            <?php if ($message): ?>
                <div class="alert alert-info text-center">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Topik</label>
                    <input
                        type="text"
                        name="topic"
                        class="form-control"
                        placeholder="Contoh: logika dasar, revolusi, cerpen"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Submit Topik
                </button>
            </form>

            <hr>

            <div class="text-center">
                <a href="../auth/login.php" class="btn btn-sm btn-outline-secondary">
                    Logout
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

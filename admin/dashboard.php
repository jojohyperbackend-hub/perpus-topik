<?php
require_once __DIR__ . '/../config/config.php';

// ==============================
// ROLE GUARD (PENJAGA SAJA)
// ==============================
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'penjaga') {
    header('Location: ../auth/login.php');
    exit;
}

// ==============================
// AMBIL DATA TOPIK POPULER
// ==============================
$query = "SELECT topic, count, last_searched 
          FROM topics 
          ORDER BY count DESC, last_searched DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Penjaga | Perpus</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h3 class="mb-3">Papan Topik Populer</h3>

    <p class="text-muted">
        Data ini menunjukkan topik yang sering dicari pengunjung.
        Digunakan untuk rekomendasi buku manual.
    </p>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (mysqli_num_rows($result) === 0): ?>
                <p class="text-center text-muted mb-0">
                    Belum ada topik yang dicari.
                </p>
            <?php else: ?>
                <table class="table table-bordered table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Topik</th>
                            <th>Jumlah Dicari</th>
                            <th>Terakhir Dicari</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['topic']) ?></td>
                                <td class="text-center"><?= $row['count'] ?></td>
                                <td><?= $row['last_searched'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>

    <div class="mt-3 d-flex justify-content-between">
        <a href="../reset/reset.php" class="btn btn-danger btn-sm">
            Reset Data Bulanan
        </a>

        <a href="../auth/login.php" class="btn btn-secondary btn-sm">
            Logout
        </a>
    </div>
</div>

</body>
</html>

<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Membuat token CSRF jika belum tersedia.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Mengambil seluruh riwayat proyek beserta jumlah anggota dan tugas
$sql = "
    SELECT
        p.id,
        p.project_name,
        p.created_at,
        COUNT(DISTINCT m.id) AS total_members,
        COUNT(DISTINCT t.id) AS total_tasks
    FROM projects p
    LEFT JOIN members m ON m.project_id = p.id
    LEFT JOIN tasks t ON t.project_id = p.id
    GROUP BY p.id, p.project_name, p.created_at
    ORDER BY p.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$projects = $stmt->fetchAll();

// Mengamankan output HTML
function escapeHtml($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Proyek - GroupTask</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                GroupTask
            </a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    Beranda
                </a>

                <a class="nav-link active" href="history.php">
                    Riwayat Proyek
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <h1 class="fw-bold">Riwayat Proyek</h1>

            <p class="text-muted">
                Lihat kembali seluruh proyek yang telah dibuat.
            </p>
        </div>

        <?php if (empty($projects)): ?>

            <div class="alert alert-info">
                Belum ada proyek yang tersimpan.
            </div>

            <a href="index.php" class="btn btn-success">
                Buat Proyek Baru
            </a>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($projects as $project): ?>

                    <div class="col-12 col-md-6 col-lg-4">

                        <div class="card h-100 shadow-sm border-0">

                            <div class="card-body">

                                <h5 class="card-title fw-bold">
                                    <?= escapeHtml($project['project_name']) ?>
                                </h5>

                                <p class="text-muted small mb-3">
                                    Dibuat:
                                    <?= escapeHtml(
                                        date(
                                            'd-m-Y H:i',
                                            strtotime($project['created_at'])
                                        )
                                    ) ?>
                                </p>

                                <div class="d-flex justify-content-between mb-3">

                                    <span>
                                        Anggota:
                                        <strong>
                                            <?= (int) $project['total_members'] ?>
                                        </strong>
                                    </span>

                                    <span>
                                        Tugas:
                                        <strong>
                                            <?= (int) $project['total_tasks'] ?>
                                        </strong>
                                    </span>

                                </div>


<a
    href="detail.php?id=<?= (int) $project['id'] ?>"
    class="btn btn-success w-100 mb-2"
>
    Lihat Detail
</a>

<form
    action="delete.php"
    method="POST"
    onsubmit="return confirm('Apakah kamu yakin ingin menghapus proyek ini beserta seluruh anggota dan tugasnya?');"
>
    <input
        type="hidden"
        name="project_id"
        value="<?= (int) $project['id'] ?>"
    >

    <input
        type="hidden"
        name="csrf_token"
        value="<?= escapeHtml($_SESSION['csrf_token']) ?>"
    >

    <button type="submit" class="btn btn-outline-danger w-100">
        Hapus Proyek
    </button>
</form>


                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>

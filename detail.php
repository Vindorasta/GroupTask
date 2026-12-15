<?php

// Memuat koneksi database
require_once __DIR__ . '/config/database.php';

// Memvalidasi ID proyek dari URL
$projectId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if ($projectId === false || $projectId === null || $projectId < 1) {
    http_response_code(400);
    exit('ID proyek tidak valid. <a href="history.php">Kembali ke riwayat</a>');
}

// Mengambil informasi proyek
$projectQuery = "
    SELECT id, project_name, created_at
    FROM projects
    WHERE id = :project_id
";

$stmt = $pdo->prepare($projectQuery);
$stmt->execute(['project_id' => $projectId]);

$project = $stmt->fetch();

// Memeriksa apakah proyek ditemukan
if (!$project) {
    http_response_code(404);
    exit('Proyek tidak ditemukan. <a href="history.php">Kembali ke riwayat</a>');
}

// Mengambil seluruh anggota proyek
$memberQuery = "
    SELECT id, member_name
    FROM members
    WHERE project_id = :project_id
    ORDER BY id ASC
";

$stmt = $pdo->prepare($memberQuery);
$stmt->execute(['project_id' => $projectId]);

$members = $stmt->fetchAll();

// Mengambil seluruh tugas proyek
$taskQuery = "
    SELECT id, member_id, task_name
    FROM tasks
    WHERE project_id = :project_id
    ORDER BY id ASC
";

$stmt = $pdo->prepare($taskQuery);
$stmt->execute(['project_id' => $projectId]);

$tasks = $stmt->fetchAll();

// Mengelompokkan tugas berdasarkan ID anggota
$tasksByMember = [];

foreach ($members as $member) {
    $tasksByMember[$member['id']] = [];
}

foreach ($tasks as $task) {
    if (array_key_exists($task['member_id'], $tasksByMember)) {
        $tasksByMember[$task['member_id']][] = $task;
    }
}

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

    <title>Detail Proyek - GroupTask</title>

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

        <a href="history.php" class="btn btn-outline-secondary mb-4">
            &larr; Kembali ke Riwayat
        </a>

        <div class="mb-4">

            <h1 class="fw-bold">
                <?= escapeHtml($project['project_name']) ?>
            </h1>

            <p class="text-muted">
                Dibuat:
                <?= escapeHtml(
                    date(
                        'd-m-Y H:i',
                        strtotime($project['created_at'])
                    )
                ) ?>
            </p>

            <div class="d-flex flex-wrap gap-3">

                <span class="badge bg-success fs-6">
                    <?= count($members) ?> Anggota
                </span>

                <span class="badge bg-primary fs-6">
                    <?= count($tasks) ?> Tugas
                </span>

            </div>

        </div>

        <h3 class="fw-bold mb-3">
            Pembagian Tugas
        </h3>

        <?php if (empty($members)): ?>

            <div class="alert alert-info">
                Belum ada anggota dalam proyek ini.
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($members as $index => $member): ?>

                    <div class="col-12 col-md-6">

                        <div class="card h-100 shadow-sm border-0">

                            <div class="card-body">

                                <h5 class="card-title fw-bold">
                                    <?= $index + 1 ?>.
                                    <?= escapeHtml($member['member_name']) ?>
                                </h5>

                                <p class="text-muted small">
                                    <?= count($tasksByMember[$member['id']]) ?>
                                    tugas diberikan
                                </p>

                                <hr>

                                <?php if (empty($tasksByMember[$member['id']])): ?>

                                    <p class="text-muted mb-0">
                                        Belum ada tugas.
                                    </p>

                                <?php else: ?>

                                    <ul class="list-group list-group-flush">

                                        <?php foreach ($tasksByMember[$member['id']] as $task): ?>

                                            <li class="list-group-item px-0">
                                                <?= escapeHtml($task['task_name']) ?>
                                            </li>

                                        <?php endforeach; ?>

                                    </ul>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>

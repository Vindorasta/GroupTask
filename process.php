<?php

// Memuat koneksi database dan fungsi backend
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/functions/validation.php';
require_once __DIR__ . '/functions/distribution.php';

// Memastikan halaman hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

// Mengambil data dari formulir
$projectName = $_POST['project_name'] ?? '';
$members = $_POST['members'] ?? [];
$tasks = $_POST['tasks'] ?? [];

// Memvalidasi data
$validation = validateProject(
    $projectName,
    $members,
    $tasks
);

// Memeriksa apakah terdapat kesalahan validasi
if (!empty($validation['errors'])) {
    http_response_code(422);

    echo '<h2>Terjadi kesalahan:</h2>';
    echo '<ul>';

    foreach ($validation['errors'] as $error) {
        echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    echo '</ul>';

    exit;
}

// Mengambil data yang sudah divalidasi
$projectName = $validation['data']['project_name'];
$members = $validation['data']['members'];
$tasks = $validation['data']['tasks'];

// Menjalankan proses pembagian tugas
$assignments = distributeTasks($members, $tasks);

// Memulai transaksi database
try {
    $pdo->beginTransaction();

    // Menyiapkan query untuk menyimpan proyek
    $projectQuery = $pdo->prepare(
        "INSERT INTO projects (project_name)
         VALUES (:project_name)"
    );

    $projectQuery->execute([
        ':project_name' => $projectName
    ]);

    // Mengambil ID proyek yang baru dibuat
    $projectId = (int) $pdo->lastInsertId();

    // Menyiapkan query untuk menyimpan anggota
    $memberQuery = $pdo->prepare(
        "INSERT INTO members (project_id, member_name)
         VALUES (:project_id, :member_name)"
    );

    // Menyimpan ID anggota berdasarkan nama
    $memberIds = [];

    foreach ($members as $member) {
        $memberQuery->execute([
            ':project_id' => $projectId,
            ':member_name' => $member
        ]);

        $memberIds[$member] = (int) $pdo->lastInsertId();
    }

        // Menyiapkan query untuk menyimpan tugas
    $taskQuery = $pdo->prepare(
        "INSERT INTO tasks (project_id, member_id, task_name)
         VALUES (:project_id, :member_id, :task_name)"
    );

    // Menyimpan setiap tugas sesuai hasil pembagian
    foreach ($assignments as $assignment) {
        $memberId = $memberIds[$assignment['member_name']];

        foreach ($assignment['tasks'] as $task) {
            $taskQuery->execute([
                ':project_id' => $projectId,
                ':member_id' => $memberId,
                ':task_name' => $task
            ]);
        }
    }

        // Menyimpan seluruh perubahan secara permanen
    $pdo->commit();

} catch (Throwable $e) {

    // Membatalkan seluruh perubahan jika terjadi kesalahan
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Mencatat detail kesalahan untuk keperluan debugging
    error_log($e->getMessage());

    http_response_code(500);
    exit('Terjadi kesalahan saat menyimpan data proyek.');
}

// Menampilkan hasil pembagian tugas
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Pembagian Tugas - GroupTask</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <span class="text-success">Group</span>Task
            </a>

            <span class="text-secondary small">
                Smart Task Distribution
            </span>
        </div>
    </nav>

    <!-- Result Section -->
    <main class="result-section py-5">
        <div class="container">

            <!-- Success Heading -->
            <div class="text-center mb-5">
                <div class="mb-3">
                    <span class="badge bg-success-subtle text-success px-3 py-2">
                        PEMBAGIAN BERHASIL
                    </span>
                </div>

                <h1 class="fw-bold">
                    Tugas Berhasil Dibagikan!
                </h1>

                <p class="text-secondary">
                    Berikut hasil pembagian tugas otomatis untuk proyekmu.
                </p>
            </div>

            <!-- Project Summary -->
            <div class="result-summary card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold mb-3">
                        <?= htmlspecialchars($projectName, ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="summary-item">
                                <span class="text-secondary small">Total Anggota</span>
                                <h3 class="fw-bold mb-0">
                                    <?= count($members) ?>
                                </h3>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="summary-item">
                                <span class="text-secondary small">Total Tugas</span>
                                <h3 class="fw-bold mb-0">
                                    <?= count($tasks) ?>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assignment Results -->
            <h2 class="h4 fw-bold mb-3">
                Hasil Pembagian Tugas
            </h2>

            <div class="row g-3">

                <?php foreach ($assignments as $assignment): ?>

                    <div class="col-md-6">
                        <div class="card assignment-card h-100 border-0 shadow-sm">
                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h5 fw-bold mb-0">
                                        <?= htmlspecialchars($assignment['member_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <span class="badge bg-success-subtle text-success">
                                        <?= $assignment['task_count'] ?> Tugas
                                    </span>
                                </div>

                                <ul class="list-group list-group-flush">

                                    <?php foreach ($assignment['tasks'] as $task): ?>

                                        <li class="list-group-item px-0">
                                            <?= htmlspecialchars($task, ENT_QUOTES, 'UTF-8') ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Back Button -->
            <div class="text-center mt-5">
                <a href="index.php" class="btn btn-success btn-lg px-4">
                    Kembali ke Halaman Utama
                </a>
            </div>

        </div>
    </main>

</body>
</html>

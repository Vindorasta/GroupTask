<?php

session_start();

require_once __DIR__ . '/config/database.php';

// Pastikan permintaan berasal dari metode POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode permintaan tidak diizinkan.');
}

// Validasi ID proyek.
$projectId = filter_input(INPUT_POST, 'project_id', FILTER_VALIDATE_INT);

if ($projectId === false || $projectId === null || $projectId < 1) {
    http_response_code(400);
    exit('ID proyek tidak valid.');
}

// Validasi token CSRF.
$csrfToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($csrfToken) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $csrfToken)
) {
    http_response_code(403);
    exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM projects WHERE id = :project_id"
    );

    $stmt->execute([
        'project_id' => $projectId
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        exit('Proyek tidak ditemukan.');
    }

    // Perbarui token setelah penghapusan berhasil.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header('Location: history.php?deleted=1');
    exit;

} catch (PDOException $e) {
    error_log('Gagal menghapus proyek: ' . $e->getMessage());

    http_response_code(500);
    exit('Terjadi kesalahan saat menghapus proyek.');
}

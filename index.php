<?php
// Halaman utama GroupTask
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GroupTask - Pembagian Tugas Kelompok</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="text-success">Group</span>Task
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-secondary d-none d-md-inline">
                Smart Task Distribution
            </span>

            <a href="history.php" class="btn btn-outline-success btn-sm">
                Riwayat Proyek
            </a>
        </div>
    </div>
</nav>


<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <span class="badge bg-success-subtle text-success mb-3">
            GROUP PROJECT MADE SIMPLE
        </span>

        <h1 class="hero-title">
            Kerja Kelompok Jadi Lebih
            <span class="text-success">Terorganisir.</span>
        </h1>

        <p class="hero-description">
            Bagikan tugas kelompok secara otomatis dan merata.
            Fokus pada kolaborasi, biarkan GroupTask mengatur pembagian tugas.
        </p>

        <a href="#project-form" class="btn btn-success btn-lg mt-3">
            Mulai Buat Proyek
        </a>
    </div>
</section>

<!-- Project Form Section -->
<section class="project-section" id="project-form">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">LET'S GET STARTED</span>

            <h2>Buat Proyek Kelompokmu</h2>

            <p>
                Masukkan informasi proyek, anggota, dan tugas
                untuk memulai pembagian otomatis.
            </p>
        </div>

        <div class="project-card">

            <form action="process.php" method="POST" id="projectForm">

                <!-- Project Name -->
                <div class="mb-4">
                    <label for="project_name" class="form-label fw-semibold">
                        Nama Proyek
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="project_name"
                        name="project_name"
                        placeholder="Contoh: Pengembangan Website Kampus"
                        maxlength="100"
                        required
                    >
                </div>
                                    <!-- Members Section -->
                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <label class="form-label fw-semibold mb-1">
                                Anggota Kelompok
                            </label>

                            <p class="text-secondary small mb-0">
                                Tambahkan anggota yang akan mengerjakan proyek.
                            </p>
                        </div>

                        <span class="badge bg-success-subtle text-success" id="memberCount">
                            1 / 20 Anggota
                        </span>
                    </div>

                    <div id="memberList">

                        <div class="member-item input-group mb-2">
                            <span class="input-group-text">01</span>

                            <input
                                type="text"
                                class="form-control"
                                name="members[]"
                                placeholder="Nama anggota"
                                maxlength="50"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-danger remove-member"
                                disabled
                            >
                                Hapus
                            </button>
                        </div>

                    </div>

                    <button
                        type="button"
                        class="btn btn-outline-success btn-sm mt-2"
                        id="addMember"
                    >
                        + Tambah Anggota
                    </button>

                </div>
                                <!-- Tasks Section -->
                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <label class="form-label fw-semibold mb-1">
                                Daftar Tugas
                            </label>

                            <p class="text-secondary small mb-0">
                                Masukkan seluruh tugas yang harus diselesaikan.
                            </p>
                        </div>

                        <span class="badge bg-success-subtle text-success" id="taskCount">
                            1 / 100 Tugas
                        </span>
                    </div>

                    <div id="taskList">

                        <div class="task-item input-group mb-2">
                            <span class="input-group-text">01</span>

                            <input
                                type="text"
                                class="form-control"
                                name="tasks[]"
                                placeholder="Contoh: Membuat desain UI"
                                maxlength="150"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-danger remove-task"
                                disabled
                            >
                                Hapus
                            </button>
                        </div>

                    </div>

                    <button
                        type="button"
                        class="btn btn-outline-success btn-sm mt-2"
                        id="addTask"
                    >
                        + Tambah Tugas
                    </button>

                </div>
                                <!-- Submit Section -->
                <div class="submit-section text-center mt-4">

                    <hr class="mb-4">

                    <button
                        type="submit"
                        class="btn btn-success btn-lg w-100"
                        id="submitButton"
                    >
                        Bagikan Tugas Otomatis
                    </button>

                    <p class="text-secondary small mt-3 mb-0">
                        GroupTask akan membagikan tugas secara merata
                        berdasarkan jumlah tugas setiap anggota.
                    </p>

                </div>
            </form>

        </div>

    </div>
</section>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>

</body>
</html>
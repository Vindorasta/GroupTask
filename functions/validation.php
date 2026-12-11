
<?php

function validateProject($projectName, $members, $tasks)
{
    $errors = [];

    // Validasi nama proyek
    if (!is_string($projectName)) {
        $errors[] = 'Format nama proyek tidak valid.';
        $projectName = '';
    }

    $projectName = trim($projectName);

    if ($projectName === '') {
        $errors[] = 'Nama proyek wajib diisi.';
    } elseif (mb_strlen($projectName) > 100) {
        $errors[] = 'Nama proyek maksimal 100 karakter.';
    }

    // Validasi jumlah anggota
    if (!is_array($members)) {
        $errors[] = 'Format data anggota tidak valid.';
        $members = [];
    }

    if (count($members) < 1) {
        $errors[] = 'Minimal harus ada 1 anggota.';
    } elseif (count($members) > 20) {
        $errors[] = 'Maksimal hanya boleh ada 20 anggota.';
    }

    // Validasi nama anggota
    $cleanMembers = [];

    foreach ($members as $member) {
        if (!is_string($member)) {
            $errors[] = 'Format nama anggota tidak valid.';
            continue;
        }

        $member = trim($member);

        if ($member === '') {
            $errors[] = 'Nama anggota tidak boleh kosong.';
        } elseif (mb_strlen($member) > 50) {
            $errors[] = 'Nama anggota maksimal 50 karakter.';
        }

        $cleanMembers[] = $member;
    }

    // Validasi duplikasi anggota
    $normalizedMembers = array_map(
        fn($name) => mb_strtolower($name),
        $cleanMembers
    );

    if (count($normalizedMembers) !== count(array_unique($normalizedMembers))) {
        $errors[] = 'Nama anggota tidak boleh duplikat.';
    }

    // Validasi jumlah tugas
    if (!is_array($tasks)) {
        $errors[] = 'Format data tugas tidak valid.';
        $tasks = [];
    }

    if (count($tasks) < 1) {
        $errors[] = 'Minimal harus ada 1 tugas.';
    } elseif (count($tasks) > 100) {
        $errors[] = 'Maksimal hanya boleh ada 100 tugas.';
    }

    // Validasi nama tugas
    $cleanTasks = [];

    foreach ($tasks as $task) {
        if (!is_string($task)) {
            $errors[] = 'Format nama tugas tidak valid.';
            continue;
        }

        $task = trim($task);

        if ($task === '') {
            $errors[] = 'Nama tugas tidak boleh kosong.';
        } elseif (mb_strlen($task) > 150) {
            $errors[] = 'Nama tugas maksimal 150 karakter.';
        }

        $cleanTasks[] = $task;
    }

    return [
        'errors' => $errors,
        'data' => [
            'project_name' => $projectName,
            'members' => $cleanMembers,
            'tasks' => $cleanTasks
        ]
    ];
}

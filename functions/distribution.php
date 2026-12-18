<?php

function distributeTasks($members, $tasks)
{
        // Menangani kondisi ketika tidak ada anggota.
    if (empty($members)) {
        if (empty($tasks)) {
            return [];
        }

        throw new InvalidArgumentException(
            'Tidak dapat membagikan tugas tanpa anggota.'
        );
    }
    // Menyiapkan daftar anggota dan jumlah tugas
    $assignments = [];

    foreach ($members as $index => $member) {
        $assignments[$index] = [
            'member_name' => $member,
            'tasks' => [],
            'task_count' => 0
        ];
    }

    // Membagikan setiap tugas kepada anggota
    foreach ($tasks as $task) {

        // Menganggap anggota pertama sebagai penerima awal
        $selectedIndex = 0;

        // Mencari anggota dengan jumlah tugas paling sedikit
        foreach ($assignments as $index => $assignment) {
            if (
                $assignment['task_count'] <
                $assignments[$selectedIndex]['task_count']
            ) {
                $selectedIndex = $index;
            }
        }

        // Memberikan tugas kepada anggota terpilih
        $assignments[$selectedIndex]['tasks'][] = $task;

        // Menambah jumlah tugas anggota
        $assignments[$selectedIndex]['task_count']++;
    }

    return $assignments;
}

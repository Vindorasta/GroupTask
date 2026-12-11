// ========================================
// MEMBER MANAGEMENT
// ========================================

// Mengambil elemen daftar anggota
const memberList = document.getElementById("memberList");

// Mengambil tombol tambah anggota
const addMemberButton = document.getElementById("addMember");

// Mengambil indikator jumlah anggota
const memberCount = document.getElementById("memberCount");

// Batas maksimal anggota
const MAX_MEMBERS = 20;

// Memperbarui nomor urut dan jumlah anggota
function updateMemberList() {

    // Mengambil seluruh input anggota
    const memberItems = memberList.querySelectorAll(".member-item");

    // Memperbarui nomor urut anggota
    memberItems.forEach((item, index) => {
        const number = item.querySelector(".input-group-text");

        number.textContent = String(index + 1).padStart(2, "0");
    });

    // Memperbarui indikator jumlah anggota
    memberCount.textContent = `${memberItems.length} / ${MAX_MEMBERS} Anggota`;

    // Mengatur tombol tambah anggota
    addMemberButton.disabled = memberItems.length >= MAX_MEMBERS;

    // Mengatur tombol hapus anggota
    memberItems.forEach((item) => {
        const removeButton = item.querySelector(".remove-member");

        removeButton.disabled = memberItems.length <= 1;
    });
}

// Menambahkan anggota baru
function addMember() {

    // Menghitung jumlah anggota saat ini
    const currentMembers = memberList.querySelectorAll(".member-item").length;

    // Memeriksa batas maksimal anggota
    if (currentMembers >= MAX_MEMBERS) {
        return;
    }

    // Membuat elemen anggota baru
    const memberItem = document.createElement("div");

    memberItem.className = "member-item input-group mb-2";

    memberItem.innerHTML = `
        <span class="input-group-text"></span>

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
        >
            Hapus
        </button>
    `;

    // Memasukkan anggota baru ke daftar
    memberList.appendChild(memberItem);

    // Memperbarui tampilan anggota
    updateMemberList();

    // Memfokuskan kursor ke input anggota baru
    memberItem.querySelector("input").focus();
}

// Menjalankan fungsi ketika tombol tambah anggota diklik
addMemberButton.addEventListener("click", addMember);

// Memperbarui tampilan anggota saat halaman pertama kali dimuat
updateMemberList();

// Menangani klik tombol hapus anggota
memberList.addEventListener("click", function (event) {

    // Memeriksa apakah tombol yang diklik adalah tombol hapus
    if (event.target.classList.contains("remove-member")) {

        // Mengambil seluruh anggota
        const memberItems = memberList.querySelectorAll(".member-item");

        // Memastikan minimal satu anggota tetap tersedia
        if (memberItems.length <= 1) {
            return;
        }

        // Menghapus anggota yang dipilih
        event.target.closest(".member-item").remove();

        // Memperbarui nomor urut dan jumlah anggota
        updateMemberList();
    }

});

// ========================================
// TASK MANAGEMENT
// ========================================

// Mengambil elemen daftar tugas
const taskList = document.getElementById("taskList");

// Mengambil tombol tambah tugas
const addTaskButton = document.getElementById("addTask");

// Mengambil indikator jumlah tugas
const taskCount = document.getElementById("taskCount");

// Batas maksimal tugas
const MAX_TASKS = 100;

// Memperbarui nomor urut dan jumlah tugas
function updateTaskList() {

    // Mengambil seluruh input tugas
    const taskItems = taskList.querySelectorAll(".task-item");

    // Memperbarui nomor urut tugas
    taskItems.forEach((item, index) => {
        const number = item.querySelector(".input-group-text");

        number.textContent = String(index + 1).padStart(2, "0");
    });

    // Memperbarui indikator jumlah tugas
    taskCount.textContent = `${taskItems.length} / ${MAX_TASKS} Tugas`;

    // Mengatur tombol tambah tugas
    addTaskButton.disabled = taskItems.length >= MAX_TASKS;

    // Mengatur tombol hapus tugas
    taskItems.forEach((item) => {
        const removeButton = item.querySelector(".remove-task");

        removeButton.disabled = taskItems.length <= 1;
    });
}

// Menambahkan tugas baru
function addTask() {

    // Menghitung jumlah tugas saat ini
    const currentTasks = taskList.querySelectorAll(".task-item").length;

    // Memeriksa batas maksimal tugas
    if (currentTasks >= MAX_TASKS) {
        return;
    }

    // Membuat elemen tugas baru
    const taskItem = document.createElement("div");

    taskItem.className = "task-item input-group mb-2";

    taskItem.innerHTML = `
        <span class="input-group-text"></span>

        <input
            type="text"
            class="form-control"
            name="tasks[]"
            placeholder="Nama tugas"
            maxlength="150"
            required
        >

        <button
            type="button"
            class="btn btn-outline-danger remove-task"
        >
            Hapus
        </button>
    `;

    // Memasukkan tugas baru ke daftar
    taskList.appendChild(taskItem);

    // Memperbarui tampilan tugas
    updateTaskList();

    // Memfokuskan kursor ke input tugas baru
    taskItem.querySelector("input").focus();
}

// Menjalankan fungsi ketika tombol tambah tugas diklik
addTaskButton.addEventListener("click", addTask);

// Memperbarui tampilan tugas saat halaman pertama kali dimuat
updateTaskList();

// Menangani klik tombol hapus tugas
taskList.addEventListener("click", function (event) {

    // Memeriksa apakah tombol yang diklik adalah tombol hapus
    if (event.target.classList.contains("remove-task")) {

        // Mengambil seluruh tugas
        const taskItems = taskList.querySelectorAll(".task-item");

        // Memastikan minimal satu tugas tetap tersedia
        if (taskItems.length <= 1) {
            return;
        }

        // Menghapus tugas yang dipilih
        event.target.closest(".task-item").remove();

        // Memperbarui nomor urut dan jumlah tugas
        updateTaskList();
    }

});
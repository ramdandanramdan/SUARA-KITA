<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manajemen Aspirasi | SUARA KITA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F3F4F6;
            color: #1F2937;
        }
        .sidebar {
            background-color: #1F1F1F;
            transition: transform 0.3s ease-in-out;
        }
        .sidebar a {
            color: #D1D5DB;
        }
        .sidebar a:hover {
            background-color: #2D2D2D;
            color: #FF004D;
        }
        .sidebar a.active {
            background-color: #FF004D;
            color: #1F1F1F;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(255, 0, 77, 0.5);
        }
        .table-container {
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .stat-card {
            background-color: #FFFFFF;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        /* ----- Page Transition Overlay Styles ----- */
        #page-transition-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1F1F1F; /* Warna latar belakang overlay */
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: opacity 1s ease, visibility 1s ease; /* Durasi transisi overlay */
        }
        #page-transition-overlay.is-hidden {
            opacity: 0;
            visibility: hidden;
        }
        #page-transition-overlay .transition-text {
            color: #FF004D; /* Warna teks pada overlay */
            font-size: 3rem;
            font-weight: bold;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInAndUp 1s forwards; /* Animasi teks muncul */
            text-shadow: 0 0 15px rgba(255, 0, 77, 0.6);
        }
        @keyframes fadeInAndUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ----- Main Content Fade-in Animation ----- */
        .main-content-fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: contentFadeIn 0.8s ease-out 1s forwards; /* Delay 1s setelah overlay hilang */
        }
        @keyframes contentFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal text-gray-800">

<div id="page-transition-overlay">
    <span class="transition-text">SUARA KITA!</span>
</div>

<div class="flex flex-col md:flex-row min-h-screen">
    <aside id="sidebar" class="sidebar w-full md:w-64 space-y-6 py-7 px-2 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-50">
        <div class="text-white text-2xl font-bold flex items-center justify-center mb-6">
            <span class="text-red-500 font-bold">SUARA</span> KITA
        </div>
        <nav>
            <a href="<?php echo base_url('admin'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="<?php echo base_url('admin/manajemen_aspirasi'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2 active">
                <i class="fas fa-envelope mr-3"></i>
                Manajemen Aspirasi
            </a>
            <a href="<?php echo base_url('admin/manajemen_pengguna'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-users mr-3"></i>
                Manajemen Pengguna
            </a>
            <a href="<?php echo base_url('admin/manajemen_laporan'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-chart-line mr-3"></i>
                Laporan
            </a>
            <a href="<?php echo base_url('auth/logout'); ?>" class="block py-3 px-4 rounded-xl transition duration-200">
                <i class="fas fa-sign-out-alt mr-3"></i>
                Logout
            </a>
        </nav>
    </aside>

    <div class="flex-1 overflow-x-hidden overflow-y-auto">
        <header class="flex justify-between items-center py-4 px-6 bg-white border-b-2 border-red-600 md:hidden z-40">
            <button id="sidebarToggle" class="text-gray-600 focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <div class="flex items-center">
                <a href="<?php echo base_url('auth/logout'); ?>" class="text-red-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </a>
            </div>
        </header>

        <main id="mainContent" class="flex-1 p-6 bg-gray-100 min-h-screen main-content-fade-in">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center w-full max-w-6xl mb-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4 md:mb-0">Manajemen Aspirasi</h1>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gray-700 mb-4">Daftar Semua Aspirasi</h2>

                <?php if($this->session->flashdata('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                    <span class="block sm:inline"><?php echo $this->session->flashdata('success'); ?></span>
                </div>
                <?php endif; ?>

                <div class="flex flex-col sm:flex-row justify-between items-center mb-4 space-y-4 sm:space-y-0 sm:space-x-4">
                    <div class="relative w-full sm:w-1/2">
                        <input id="searchInput" type="text" placeholder="Cari aspirasi..." class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                    <div class="relative w-full sm:w-1/3">
                        <select id="filterStatus" class="w-full pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500 text-gray-700">
                            <option value="all">Semua Status</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-lg shadow-inner border border-gray-200 table-container">
                    <table class="min-w-full table-auto" id="aspirasiTable">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <tr>
                                <th class="py-3 px-6 text-left">Nama Pengirim</th>
                                <th class="py-3 px-6 text-left">Judul</th>
                                <th class="py-3 px-6 text-left">Ditujukan</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Tanggal Kirim</th>
                                <th class="py-3 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php if (empty($all_aspirasi)): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td colspan="6" class="py-6 px-6 text-center italic">Tidak ada aspirasi yang ditemukan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($all_aspirasi as $aspirasi): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors" data-status="<?php echo html_escape($aspirasi->status); ?>">
                                        <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo html_escape($aspirasi->user_nama); ?></td>
                                        <td class="py-3 px-6 text-left"><?php echo html_escape($aspirasi->judul); ?></td>
                                        <td class="py-3 px-6 text-left"><?php echo html_escape($aspirasi->kategori); ?></td>
                                        <td class="py-3 px-6 text-left">
                                            <?php 
                                                $status_color = 'bg-gray-200 text-gray-700';
                                                if ($aspirasi->status === 'diproses') {
                                                    $status_color = 'bg-yellow-100 text-yellow-600';
                                                } elseif ($aspirasi->status === 'selesai') {
                                                    $status_color = 'bg-green-100 text-green-600';
                                                }
                                            ?>
                                            <span class="py-1 px-3 rounded-full text-xs font-medium <?php echo $status_color; ?>"><?php echo html_escape(ucfirst($aspirasi->status)); ?></span>
                                        </td>
                                        <td class="py-3 px-6 text-left"><?php echo date('d M Y H:i', strtotime($aspirasi->created_at)); ?></td>
                                        <td class="py-3 px-6 text-center">
                                            <div class="flex item-center justify-center space-x-2">
                                                <a href="<?php echo base_url('admin/view_aspirasi/' . $aspirasi->id); ?>" class="w-8 h-8 rounded-full flex items-center justify-center text-blue-500 transition-colors hover:bg-blue-100" title="Lihat">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button onclick="showDeleteModal('<?php echo base_url('admin/delete_aspirasi/' . $aspirasi->id); ?>')" class="w-8 h-8 rounded-full flex items-center justify-center text-red-500 transition-colors hover:bg-red-100" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t-2 border-gray-200 py-4 px-6 text-center text-sm text-gray-500 mt-6">
            <strong>Copyright &copy; 2023 SUARA KITA.</strong> All rights reserved.
        </footer>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-xl p-6 w-96 max-w-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Konfirmasi Hapus</h3>
        <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin ingin menghapus aspirasi ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex justify-end space-x-3">
            <button id="cancelDelete" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-300 transition-colors">Batal</button>
            <a id="confirmDeleteBtn" href="#" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 transition-colors">Hapus</a>
        </div>
    </div>
</div>

<script>
    // Page Transition Overlay Script
    window.addEventListener('load', () => {
        const overlay = document.getElementById('page-transition-overlay');
        const mainContent = document.getElementById('mainContent');

        // Hide overlay
        overlay.classList.add('is-hidden');
        overlay.addEventListener('transitionend', () => {
            overlay.style.display = 'none';
            document.body.style.overflow = 'auto'; // Mengembalikan scroll body
            // Trigger main content fade-in
            mainContent.style.opacity = '1';
            mainContent.style.transform = 'translateY(0)';
        });
    });

    // Sidebar toggle for mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const body = document.body;

    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    document.addEventListener('click', (event) => {
        if (window.innerWidth < 768 && !sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
            sidebar.classList.add('-translate-x-full');
        }
    });

    // Modal Confirmation for Delete
    const deleteModal = document.getElementById('deleteModal');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const cancelDeleteBtn = document.getElementById('cancelDelete');

    function showDeleteModal(deleteUrl) {
        confirmDeleteBtn.href = deleteUrl;
        deleteModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Mencegah scroll saat modal terbuka
    }

    cancelDeleteBtn.addEventListener('click', () => {
        deleteModal.classList.add('hidden');
        document.body.style.overflow = 'auto'; // Mengembalikan scroll body
    });

    window.addEventListener('click', (event) => {
        if (event.target === deleteModal) {
            deleteModal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Mengembalikan scroll body
        }
    });

    // Filter and Search Aspirasi Table
    const filterStatus = document.getElementById('filterStatus');
    const searchInput = document.getElementById('searchInput');
    const aspirasiTableBody = document.getElementById('aspirasiTable').getElementsByTagName('tbody')[0];
    let originalRows = Array.from(aspirasiTableBody.getElementsByTagName('tr'));

    // Re-capture originalRows if the table content is dynamically loaded/changed
    // This is important if your data loading is AJAX-based, otherwise originalRows will be static.
    // For this example, we assume `all_aspirasi` is fully loaded on page load.

    function updateTable() {
        const searchText = searchInput.value.toLowerCase();
        const selectedStatus = filterStatus.value;
        
        let found = false;

        // Clear previous "Tidak ada aspirasi yang ditemukan." message
        const existingNoDataRow = aspirasiTableBody.querySelector('.no-data-row');
        if (existingNoDataRow) {
            existingNoDataRow.remove();
        }

        originalRows.forEach(row => {
            // Ensure row.cells exist before accessing them
            if (row.cells.length > 0) {
                const userName = row.cells[0].textContent.toLowerCase();
                const title = row.cells[1].textContent.toLowerCase();
                const category = row.cells[2].textContent.toLowerCase();
                const rowStatus = row.getAttribute('data-status');
                
                const matchesSearch = userName.includes(searchText) || 
                                      title.includes(searchText) || 
                                      category.includes(searchText);
                const matchesFilter = selectedStatus === 'all' || rowStatus === selectedStatus;

                if (matchesSearch && matchesFilter) {
                    row.style.display = '';
                    found = true;
                } else {
                    row.style.display = 'none';
                }
            } else {
                // If a row has no cells (e.g., an empty table message), ensure it's hidden or handled
                row.style.display = 'none';
            }
        });

        if (!found) {
            const newRow = document.createElement('tr');
            newRow.classList.add('border-b', 'border-gray-200', 'hover:bg-gray-50', 'no-data-row');
            newRow.innerHTML = `<td colspan="6" class="py-6 px-6 text-center italic">Tidak ada aspirasi yang ditemukan.</td>`;
            aspirasiTableBody.appendChild(newRow);
        }
    }

    // Initial table update to handle any pre-set filters/searches or empty state
    // For this use case, it will primarily set up the empty state if `all_aspirasi` is empty.
    updateTable(); 

    searchInput.addEventListener('input', updateTable);
    filterStatus.addEventListener('change', updateTable);
    
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan | SUARA KITA</title>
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
            overflow-x: hidden;
        }
        .sidebar {
            background-color: #1F1F1F;
            transition: transform 0.3s ease-in-out;
        }
        .sidebar a {
            color: #D1D5DB;
            transition: all 0.2s ease-in-out;
        }
        .sidebar a:hover {
            background-color: #2D2D2D;
            color: #FF004D;
            transform: scale(1.05);
        }
        .sidebar a.active {
            background-color: #FF004D;
            color: #1F1F1F;
            font-weight: bold;
            box-shadow: 0 0 10px rgba(255, 0, 77, 0.5);
        }
        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
        }
        .card {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .stat-card {
            position: relative;
            overflow: hidden;
        }
        .stat-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255,0,77,0.1) 0%, rgba(255,0,77,0) 100%);
            transform: translateX(-100%);
            transition: transform 0.5s ease;
        }
        .stat-card:hover:before {
            transform: translateX(0);
        }
        .stat-icon {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }
        
        /* General Animations */
        .fade-in {
            animation: fadeIn 1s ease-out;
        }
        .slide-up {
            animation: slideUp 0.8s ease-out forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            to { transform: translateY(0); opacity: 1; }
        }

        /* Page Transition Overlay */
        #page-transition-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1F1F1F;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: opacity 1s ease, visibility 1s ease;
        }
        #page-transition-overlay.is-hidden {
            opacity: 0;
            visibility: hidden;
        }
        #page-transition-overlay .transition-text {
            color: #FF004D;
            font-size: 3rem;
            font-weight: bold;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInAndUp 1s forwards;
            text-shadow: 0 0 15px rgba(255, 0, 77, 0.6);
        }
        @keyframes fadeInAndUp {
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
    <aside id="sidebar" class="sidebar w-full md:w-64 space-y-6 py-7 px-2 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-40">
        <div class="text-white text-2xl font-bold flex items-center justify-center mb-6">
            <span class="text-red-500 font-bold">SUARA</span> KITA
        </div>
        <nav>
            <a href="<?php echo base_url('admin'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="<?php echo base_url('admin/manajemen_aspirasi'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-envelope mr-3"></i>
                Manajemen Aspirasi
            </a>
            <a href="<?php echo base_url('admin/manajemen_pengguna'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-users mr-3"></i>
                Manajemen Pengguna
            </a>
            <a href="<?php echo base_url('admin/manajemen_laporan'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2 active">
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
        <header class="flex justify-between items-center py-4 px-6 bg-white border-b-2 border-red-600 md:hidden z-30">
            <button id="sidebarToggle" class="text-gray-600 focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <div class="flex items-center">
                <a href="<?php echo base_url('auth/logout'); ?>" class="text-red-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </a>
            </div>
        </header>

        <main id="mainContent" class="flex-1 p-6 bg-gray-100 min-h-screen">
            <div class="fade-in">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center w-full mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4 md:mb-0">Laporan & Statistik</h1>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 flex items-center justify-between stat-card slide-up" style="animation-delay: 0.1s;">
                        <div>
                            <div class="text-sm text-gray-500">Total Aspirasi</div>
                            <div class="text-2xl font-bold text-gray-900"><?php echo isset($total_aspirasi) ? $total_aspirasi : 0; ?></div>
                        </div>
                        <i class="fas fa-envelope-open-text text-5xl text-red-500 opacity-20 stat-icon"></i>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 flex items-center justify-between stat-card slide-up" style="animation-delay: 0.2s;">
                        <div>
                            <div class="text-sm text-gray-500">Aspirasi Diproses</div>
                            <div class="text-2xl font-bold text-gray-900"><?php echo isset($aspirasi_diproses) ? $aspirasi_diproses : 0; ?></div>
                        </div>
                        <i class="fas fa-hourglass-half text-5xl text-yellow-500 opacity-20 stat-icon"></i>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 flex items-center justify-between stat-card slide-up" style="animation-delay: 0.3s;">
                        <div>
                            <div class="text-sm text-gray-500">Aspirasi Selesai</div>
                            <div class="text-2xl font-bold text-gray-900"><?php echo isset($aspirasi_selesai) ? $aspirasi_selesai : 0; ?></div>
                        </div>
                        <i class="fas fa-check-circle text-5xl text-green-500 opacity-20 stat-icon"></i>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-6 flex items-center justify-between stat-card slide-up" style="animation-delay: 0.4s;">
                        <div>
                            <div class="text-sm text-gray-500">Total Pengguna</div>
                            <div class="text-2xl font-bold text-gray-900"><?php echo isset($total_pengguna) ? $total_pengguna : 0; ?></div>
                        </div>
                        <i class="fas fa-users text-5xl text-blue-500 opacity-20 stat-icon"></i>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 0.5s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Aspirasi Berdasarkan Kategori</h2>
                        <div class="chart-container">
                            <canvas id="aspirasiKategoriChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 0.6s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Aspirasi Berdasarkan Bulan</h2>
                        <div class="chart-container">
                            <canvas id="aspirasiBulanChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 0.7s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Perbandingan Status Aspirasi</h2>
                        <div class="chart-container">
                            <canvas id="aspirasiStatusChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 0.8s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Pendaftaran Pengguna per Bulan</h2>
                        <div class="chart-container">
                            <canvas id="usersBulanChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 0.9s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Status Pengguna</h2>
                        <div class="chart-container">
                            <canvas id="usersStatusChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 1.0s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Top 5 Kategori Terpopuler</h2>
                        <div class="chart-container">
                            <canvas id="topKategoriChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 1.1s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Aspirasi Terpopuler (Berdasarkan Komentar)</h2>
                        <div class="chart-container">
                            <canvas id="aspirasiPopulerChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-6 card slide-up" style="animation-delay: 1.2s;">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">5 Aspirasi Terbaru</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                    <tr>
                                        <th class="py-3 px-6 text-left">Judul</th>
                                        <th class="py-3 px-6 text-left">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-600 text-sm font-light">
                                    <?php if (!empty($latest_aspirasi)): ?>
                                        <?php foreach ($latest_aspirasi as $aspirasi): ?>
                                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                                            <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo html_escape($aspirasi['judul']); ?></td>
                                            <td class="py-3 px-6 text-left"><?php echo date('d M Y', strtotime($aspirasi['created_at'])); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="py-3 px-6 text-center italic">Tidak ada aspirasi terbaru.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-white border-t-2 border-gray-200 py-4 px-6 text-center text-sm text-gray-500 mt-6">
            <strong>Copyright &copy; 2023 SUARA KITA.</strong> All rights reserved.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
<script>
    // Page Transition Overlay Script
    window.addEventListener('load', () => {
        const overlay = document.getElementById('page-transition-overlay');
        overlay.classList.add('is-hidden');
    });

    // Sidebar toggle for mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
    document.addEventListener('click', (event) => {
        if (window.innerWidth < 768 && !sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
            sidebar.classList.add('-translate-x-full');
        }
    });

    // Chart.js Configuration
    Chart.register(ChartDataLabels);

    const laporanKategoriData = <?php echo json_encode($laporan_kategori); ?>;
    const laporanBulanData = <?php echo json_encode($laporan_bulan); ?>;
    const laporanStatusData = <?php echo json_encode($laporan_status); ?>;
    const usersBulanData = <?php echo json_encode($users_per_bulan); ?>;
    const usersStatusData = <?php echo json_encode($users_per_status); ?>;
    const topKategoriData = <?php echo json_encode($top_kategori); ?>;
    const aspirasiPopulerData = <?php echo json_encode($aspirasi_terpopuler); ?>;

    const kategoriLabels = laporanKategoriData.map(item => item.kategori);
    const kategoriTotals = laporanKategoriData.map(item => item.total);
    const bulanLabels = laporanBulanData.map(item => item.bulan);
    const bulanTotals = laporanBulanData.map(item => item.total);
    const statusLabels = laporanStatusData.map(item => item.status);
    const statusTotals = laporanStatusData.map(item => item.total);
    const usersBulanLabels = usersBulanData.map(item => item.bulan);
    const usersBulanTotals = usersBulanData.map(item => item.total);
    const usersStatusLabels = usersStatusData.map(item => item.status);
    const usersStatusTotals = usersStatusData.map(item => item.total);
    const topKategoriLabels = topKategoriData.map(item => item.kategori);
    const topKategoriTotals = topKategoriData.map(item => item.total);
    const populerLabels = aspirasiPopulerData.map(item => item.judul);
    const populerTotals = aspirasiPopulerData.map(item => item.total_interaksi);

    function getRandomColors(num) {
        const colors = [];
        const baseHue = Math.random() * 360;
        for (let i = 0; i < num; i++) {
            const hue = (baseHue + (i * 137.508)) % 360;
            colors.push(`hsl(${hue}, 70%, 60%)`);
        }
        return colors;
    }

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 1500,
            easing: 'easeOutQuart'
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: { family: 'Poppins' }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(31, 41, 55, 0.9)',
                titleFont: { family: 'Poppins', size: 16 },
                bodyFont: { family: 'Poppins', size: 14 },
                cornerRadius: 8,
                displayColors: true
            },
            datalabels: {
                color: '#fff',
                font: { size: 12, weight: 'bold' },
                formatter: (value) => value
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: { font: { family: 'Poppins' } }
            },
            x: {
                grid: { display: false },
                ticks: { font: { family: 'Poppins' } }
            }
        }
    };

    new Chart(document.getElementById('aspirasiKategoriChart').getContext('2d'), {
        type: 'doughnut',
        data: { labels: kategoriLabels, datasets: [{ label: 'Jumlah Aspirasi', data: kategoriTotals, backgroundColor: getRandomColors(kategoriTotals.length), borderColor: '#FFFFFF', borderWidth: 2 }] },
        options: {
            ...chartOptions,
            plugins: { ...chartOptions.plugins, datalabels: { ...chartOptions.plugins.datalabels, display: false } }
        }
    });

    new Chart(document.getElementById('aspirasiBulanChart').getContext('2d'), {
        type: 'bar',
        data: { labels: bulanLabels, datasets: [{ label: 'Jumlah Aspirasi', data: bulanTotals, backgroundColor: '#FF004D', borderColor: '#CC003E', borderWidth: 1 }] },
        options: {
            ...chartOptions,
            scales: { ...chartOptions.scales, y: { ...chartOptions.scales.y, title: { display: true, text: 'Jumlah Aspirasi' } } },
            plugins: { ...chartOptions.plugins, legend: { display: false } }
        }
    });

    new Chart(document.getElementById('aspirasiStatusChart').getContext('2d'), {
        type: 'pie',
        data: { labels: statusLabels, datasets: [{ label: 'Jumlah Aspirasi', data: statusTotals, backgroundColor: ['#FF004D', '#F59E0B', '#10B981'], borderColor: '#FFFFFF', borderWidth: 2 }] },
        options: {
            ...chartOptions,
            plugins: { ...chartOptions.plugins, datalabs: { ...chartOptions.plugins.datalabels, display: false } }
        }
    });

    new Chart(document.getElementById('usersBulanChart').getContext('2d'), {
        type: 'line',
        data: { labels: usersBulanLabels, datasets: [{ label: 'Pendaftaran Pengguna', data: usersBulanTotals, borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.2)', tension: 0.4, fill: true }] },
        options: {
            ...chartOptions,
            scales: { ...chartOptions.scales, y: { ...chartOptions.scales.y, title: { display: true, text: 'Jumlah Pengguna' } } },
            plugins: { ...chartOptions.plugins, legend: { display: false } }
        }
    });

    new Chart(document.getElementById('usersStatusChart').getContext('2d'), {
        type: 'doughnut',
        data: { labels: usersStatusLabels, datasets: [{ label: 'Jumlah Pengguna', data: usersStatusTotals, backgroundColor: ['#10B981', '#EF4444'], borderColor: '#FFFFFF', borderWidth: 2 }] },
        options: {
            ...chartOptions,
            plugins: { ...chartOptions.plugins, datalabels: { ...chartOptions.plugins.datalabels, display: false } }
        }
    });

    new Chart(document.getElementById('topKategoriChart').getContext('2d'), {
        type: 'bar',
        data: { labels: topKategoriLabels, datasets: [{ label: 'Jumlah Aspirasi', data: topKategoriTotals, backgroundColor: getRandomColors(topKategoriTotals.length) }] },
        options: {
            ...chartOptions,
            indexAxis: 'y',
            scales: { ...chartOptions.scales, x: { ...chartOptions.scales.x, title: { display: true, text: 'Jumlah Aspirasi' } } },
            plugins: { ...chartOptions.plugins, legend: { display: false } }
        }
    });

    new Chart(document.getElementById('aspirasiPopulerChart').getContext('2d'), {
        type: 'bar',
        data: { labels: populerLabels, datasets: [{ label: 'Jumlah Tanggapan', data: populerTotals, backgroundColor: getRandomColors(populerTotals.length) }] },
        options: {
            ...chartOptions,
            indexAxis: 'y',
            scales: { ...chartOptions.scales, x: { ...chartOptions.scales.x, title: { display: true, text: 'Jumlah Tanggapan' } } },
            plugins: { ...chartOptions.plugins, legend: { display: false } }
        }
    });
</script>

</body>
</html>
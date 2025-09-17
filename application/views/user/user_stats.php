<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik | SUARA KITA</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #F3F4F6;
            color: #1F2937;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            background-color: #1F1F1F;
            transition: transform 0.3s ease-in-out;
        }
        .glow-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E7EB;
            box-shadow: 0 0 15px rgba(255, 0, 77, 0.2);
            transition: all 0.3s ease-in-out;
        }
        .glow-card:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 0 25px rgba(255, 0, 77, 0.4);
        }
        .glow-icon {
            filter: drop-shadow(0 0 8px rgba(255, 0, 77, 0.6));
        }
        .glow-button {
            background-image: linear-gradient(45deg, #FF004D, #E50044);
            box-shadow: 4px 6px 15px rgba(255, 0, 77, 0.5);
            transition: all 0.3s ease-in-out;
            color: #FFFFFF;
        }
        .glow-button:hover {
            transform: translateY(-2px);
            box-shadow: 4px 8px 20px rgba(255, 0, 77, 0.8);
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
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .animate-pulse-btn {
            animation: pulse 1.5s infinite;
        }
        /* Page Transition Overlay Styles */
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
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        #page-transition-overlay.is-visible {
            opacity: 1;
            visibility: visible;
        }
        #page-transition-overlay .transition-text {
            color: #FF004D;
            font-size: 3rem;
            font-weight: bold;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
            text-shadow: 0 0 15px rgba(255, 0, 77, 0.6);
        }
        #page-transition-overlay.is-visible .transition-text {
            opacity: 1;
            transform: translateY(0);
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
            <a href="<?php echo base_url('user'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="<?php echo base_url('user/submit_aspirasi'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-edit mr-3"></i>
                Kirim Aspirasi
            </a>
            <a href="<?php echo base_url('user/statistik'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2 active">
                <i class="fas fa-chart-bar mr-3"></i>
                Statistik
            </a>
            <a href="<?php echo base_url('user/profile'); ?>" class="block py-3 px-4 rounded-xl transition duration-200">
                <i class="fas fa-user-circle mr-3"></i>
                Profil
            </a>
        </nav>
    </aside>

    <div class="flex-1 overflow-x-hidden overflow-y-auto">
        <header class="flex justify-between items-center py-4 px-6 bg-white border-b-2 border-red-600 md:hidden z-40">
            <button id="sidebarToggle" class="text-gray-600 focus:outline-none">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <div class="flex items-center">
                <span class="text-gray-600 mr-4 font-medium"><?php echo $this->session->userdata('nama'); ?></span>
                <a href="<?php echo base_url('auth/logout'); ?>" class="text-red-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-6">
            <h1 class="text-4xl font-bold text-gray-900 mb-6">Statistik Aspirasi Anda</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                <div class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-red-500 p-3 rounded-full glow-icon animate-float">
                            <i class="fas fa-inbox text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Total Aspirasi Dikirim</h3>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        <?php echo $total_aspirasi ?? '0'; ?>
                    </p>
                </div>
                
                <div class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-yellow-500 p-3 rounded-full glow-icon animate-float" style="filter: drop-shadow(0 0 8px rgba(255, 204, 0, 0.6));">
                            <i class="fas fa-hourglass-half text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Aspirasi Diproses</h3>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        <?php echo $aspirasi_diproses ?? '0'; ?>
                    </p>
                </div>

                <div class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-green-500 p-3 rounded-full glow-icon animate-float" style="filter: drop-shadow(0 0 8px rgba(0, 255, 127, 0.6));">
                            <i class="fas fa-check-circle text-white text-2xl"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Aspirasi Selesai</h3>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        <?php echo $aspirasi_selesai ?? '0'; ?>
                    </p>
                </div>
            </div>

            <div class="glow-card p-6 rounded-xl mb-6 animate__animated animate__fadeInUp">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Aspirasi Berdasarkan Kategori</h3>
                <div class="w-full">
                    <canvas id="aspirasiChart"></canvas>
                </div>
            </div>

            <div class="glow-card p-6 rounded-xl animate__animated animate__fadeInUp animate__delay-3s">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Daftar Aspirasi Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-xl">
                        <thead>
                            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Judul</th>
                                <th class="py-3 px-6 text-left">Tujuan</th>
                                <th class="py-3 px-6 text-center">Status</th>
                                <th class="py-3 px-6 text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php if (!empty($aspirasi_terbaru)): ?>
                                <?php foreach ($aspirasi_terbaru as $aspirasi): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                                        <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo htmlspecialchars($aspirasi->judul ?? 'N/A'); ?></td>
                                        <td class="py-3 px-6 text-left"><?php echo htmlspecialchars($aspirasi->sub_kategori ?? 'N/A'); ?></td>
                                        <td class="py-3 px-6 text-center">
                                            <?php
                                                $status = $aspirasi->status ?? 'Menunggu';
                                                $color = '';
                                                if ($status == 'Selesai') {
                                                    $color = 'bg-green-200 text-green-600';
                                                } elseif ($status == 'Diproses') {
                                                    $color = 'bg-yellow-200 text-yellow-600';
                                                } else {
                                                    $color = 'bg-red-200 text-red-600';
                                                }
                                            ?>
                                            <span class="py-1 px-3 rounded-full text-xs font-medium <?php echo $color; ?>"><?php echo htmlspecialchars($status); ?></span>
                                        </td>
                                        <td class="py-3 px-6 text-center"><?php echo htmlspecialchars($aspirasi->created_at ?? 'N/A'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr class="border-b border-gray-200">
                                    <td class="py-3 px-6 text-center" colspan="4">Belum ada aspirasi yang dikirim.</td>
                                </tr>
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

<script>
    // Data PHP untuk grafik
    const kategoriData = <?php echo json_encode($aspirasi_kategori); ?>;
    
    // Konversi objek PHP ke format yang dibutuhkan Chart.js
    const labels = Object.keys(kategoriData);
    const data = Object.values(kategoriData);

    // Sidebar toggle for mobile
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
    });

    // Page transition animation
    document.addEventListener('DOMContentLoaded', () => {
        const overlay = document.getElementById('page-transition-overlay');
        const links = document.querySelectorAll('a');

        links.forEach(link => {
            link.addEventListener('click', (e) => {
                const destination = link.href;
                if (link.hostname === window.location.hostname && link.getAttribute('target') !== '_blank' && !link.href.includes('#')) {
                    e.preventDefault();
                    overlay.classList.add('is-visible');
                    setTimeout(() => {
                        window.location.href = destination;
                    }, 500);
                }
            });
        });
        window.addEventListener('load', () => {
            overlay.classList.remove('is-visible');
            
            // Inisialisasi Chart.js setelah halaman dimuat
            const ctx = document.getElementById('aspirasiChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar', // Menggunakan bar chart untuk visualisasi yang jelas
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Aspirasi',
                        data: data,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.8)',
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(153, 102, 255, 0.8)',
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Jumlah Aspirasi'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Kategori'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        title: {
                            display: true,
                            text: 'Statistik Aspirasi Berdasarkan Kategori',
                            font: {
                                size: 16
                            }
                        }
                    }
                }
            });
        });
    });
</script>

</body>
</html>
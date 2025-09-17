<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SUARA KITA</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
            box-shadow: 0 4px 15px rgba(255, 0, 77, 0.5);
            transition: all 0.3s ease-in-out;
            color: #FFFFFF;
        }
        .glow-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 0, 77, 0.8);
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
        /* Carousel specific styles */
        .carousel-container {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            padding-top: 40%;
            max-height: 280px;
        }
        .carousel-container-inner {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .carousel-slide {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .carousel-slide img {
            width: 100%;
            flex-shrink: 0;
            object-fit: cover;
        }
        .carousel-dots {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
        }
        .carousel-dots .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .carousel-dots .carousel-dot.active {
            background-color: #FF004D;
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
            <a href="<?php echo base_url('user'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 active mb-2">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="<?php echo base_url('user/submit_aspirasi'); ?>" class="block py-3 px-4 rounded-xl transition duration-200">
                <i class="fas fa-edit mr-3"></i>
                Kirim Aspirasi
            </a>
            <a href="<?php echo base_url('user/statistik'); ?>" class="block py-3 px-4 rounded-xl transition duration-200">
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
                <span class="text-gray-600 mr-4 font-medium"><?php echo html_escape($this->session->userdata('nama')); ?></span>
                <a href="<?php echo base_url('auth/logout'); ?>" class="text-red-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-sign-out-alt fa-lg"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 min-h-screen">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 animate__animated animate__fadeInDown">
                <h1 class="text-3xl font-bold text-gray-900 mb-4 md:mb-0">SELAMAT DATANG! <?php echo html_escape($this->session->userdata('')); ?> </h1>
                <div class="flex items-center space-x-4">
                    <a href="<?php echo base_url('auth/logout'); ?>" class="hidden md:flex glow-button text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </div>

            <div class="carousel-container relative w-full mb-8 shadow-xl animate__animated animate__fadeInUp">
                <div class="carousel-container-inner">
                    <div class="carousel-slide h-full">
                        <img src="<?php echo base_url('assets/gojekberduka.png'); ?>" alt="Gedung DPR RI" class="rounded-xl w-full h-full object-cover">
                        <img src="<?php echo base_url('assets/dpr.jpg'); ?>" alt="Ilustrasi driver ojek online" class="rounded-xl w-full h-full object-cover">
                        <img src="<?php echo base_url('assets/demo.jpg'); ?>" alt="Aksi demonstrasi mahasiswa" class="rounded-xl w-full h-full object-cover">
                        <img src="<?php echo base_url('assets/dprjoget.png'); ?>" alt="Menteri Pertahanan Prabowo Subianto" class="rounded-xl w-full h-full object-cover">
                        <img src="<?php echo base_url('assets/ui.jpg'); ?>" alt="Gedung Rektorat Universitas Indonesia" class="rounded-xl w-full h-full object-cover">
                    </div>
                    <div class="carousel-dots"></div>
                </div>
            </div>
            
            <div class="mb-8 animate__animated animate__fadeInUp animate__delay-1s">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Layanan Unggulan</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <a href="<?php echo base_url('user/layanan_detail/lapor-aset'); ?>" class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 glow-icon animate-pulse-btn">
                            <i class="fas fa-landmark text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Lapor Aset Daerah</h3>
                        <p class="text-gray-500">Laporkan aset rusak atau bermasalah.</p>
                    </a>
                    
                    <a href="<?php echo base_url('user/layanan_detail/Izin-Demo'); ?>" class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 glow-icon animate-pulse-btn" style="animation-delay: 0.3s;">
                            <i class="fas fa-exclamation-triangle text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Lapor Izin Demo</h3>
                        <p class="text-gray-500">Laporkan perizinan demo anda disini.</p>
                    </a>
                    
                    <a href="<?php echo base_url('user/layanan_detail/pendaftaran-umkm'); ?>" class="glow-card p-6 rounded-xl text-center animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="bg-red-600 text-white rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 glow-icon animate-pulse-btn" style="animation-delay: 0.6s;">
                            <i class="fas fa-store text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Pendaftaran UMKM</h3>
                        <p class="text-gray-500">Daftarkan UMKM Anda secara online.</p>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <?php 
                    $diproses = 0;
                    $selesai = 0;
                    if (!empty($my_aspirasi)) {
                        foreach($my_aspirasi as $item) {
                            if ($item->status === 'diproses') {
                                $diproses++;
                            } elseif ($item->status === 'selesai') {
                                $selesai++;
                            }
                        }
                    }
                ?>
                <div class="glow-card p-6 rounded-xl text-center animate-float animate__animated animate__fadeInUp">
                    <div class="text-6xl text-red-500 mb-2 glow-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <p class="text-gray-900 font-bold text-3xl"><?php echo count($my_aspirasi); ?></p>
                    <p class="text-gray-500">Total Aspirasi</p>
                </div>
                <div class="glow-card p-6 rounded-xl text-center animate-float animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="text-6xl text-red-500 mb-2 glow-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <p class="text-gray-900 font-bold text-3xl"><?php echo $diproses; ?></p>
                    <p class="text-gray-500">Aspirasi Diproses</p>
                </div>
                <div class="glow-card p-6 rounded-xl text-center animate-float animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <div class="text-6xl text-red-500 mb-2 glow-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <p class="text-gray-900 font-bold text-3xl"><?php echo $selesai; ?></p>
                    <p class="text-gray-500">Aspirasi Selesai</p>
                </div>
            </div>

            <div class="glow-card p-6 rounded-xl animate__animated animate__fadeInUp animate__delay-3s">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3 sm:mb-0">Riwayat Aspirasi Anda</h3>
                    <a href="<?php echo base_url('user/submit_aspirasi'); ?>" class="glow-button text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                        <i class="fas fa-plus mr-2"></i> Kirim Aspirasi Baru
                    </a>
                </div>
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 animate__animated animate__fadeIn" role="alert">
                        <span class="block sm:inline"><?php echo $this->session->flashdata('success'); ?></span>
                    </div>
                <?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                            <tr>
                                <th class="py-3 px-6 text-left">Judul</th>
                                <th class="py-3 px-6 text-left">Ditujukan</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Tanggal</th>
                                <th class="py-3 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php if (empty($my_aspirasi)): ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-100 transition-colors duration-200">
                                    <td colspan="5" class="py-3 px-6 text-center">Belum ada aspirasi yang dikirim.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($my_aspirasi as $item): ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-100 transition-colors duration-200 animate__animated animate__fadeInUp">
                                        <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo html_escape($item->judul); ?></td>
                                        <td class="py-3 px-6 text-left"><?php echo html_escape($item->kategori); ?></td>
                                        <td class="py-3 px-6 text-left">
                                            <?php 
                                                $status_color = 'bg-gray-300 text-gray-800';
                                                if ($item->status === 'diproses') {
                                                    $status_color = 'bg-yellow-300 text-yellow-800';
                                                } elseif ($item->status === 'selesai') {
                                                    $status_color = 'bg-green-300 text-green-800';
                                                }
                                            ?>
                                            <span class="py-1 px-3 rounded-full text-xs font-medium <?php echo $status_color; ?>"><?php echo html_escape(ucfirst($item->status)); ?></span>
                                        </td>
                                        <td class="py-3 px-6 text-left"><?php echo date('d M Y', strtotime($item->created_at)); ?></td>
                                        <td class="py-3 px-6 text-center">
                                            <a href="<?php echo base_url('user/view_aspirasi/' . $item->id); ?>" class="w-4 mr-2 transform hover:text-red-500 hover:scale-125 transition-transform duration-200">
                                                <i class="fas fa-eye"></i>
                                            </a>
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

<script>
    // Sidebar toggle for mobile
    const sidebar = document.getElementById('sidebar');
    document.getElementById('sidebarToggle').addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Handle clicks outside the sidebar to close it on mobile
    document.addEventListener('click', function(event) {
        const isClickInside = sidebar.contains(event.target) || document.getElementById('sidebarToggle').contains(event.target);
        if (window.innerWidth < 768 && !isClickInside && !sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.add('-translate-x-full');
        }
    });

    // Carousel auto-slide functionality
    const carouselContainer = document.querySelector('.carousel-container');
    const carouselSlide = document.querySelector('.carousel-slide');
    const images = document.querySelectorAll('.carousel-slide img');
    const dotContainer = document.querySelector('.carousel-dots');
    const totalImages = images.length;
    let currentImageIndex = 0;

    // Create navigation dots
    for (let i = 0; i < totalImages; i++) {
        const dot = document.createElement('div');
        dot.classList.add('carousel-dot');
        if (i === 0) dot.classList.add('active');
        dotContainer.appendChild(dot);
    }
    const dots = document.querySelectorAll('.carousel-dot');
    
    function updateCarousel() {
        const offset = -currentImageIndex * 100;
        carouselSlide.style.transform = `translateX(${offset}%)`;
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentImageIndex);
        });
    }

    function nextImage() {
        currentImageIndex = (currentImageIndex + 1) % totalImages;
        updateCarousel();
    }

    let carouselInterval = setInterval(nextImage, 2000);
    
    carouselContainer.addEventListener('mouseenter', () => {
        clearInterval(carouselInterval);
    });

    carouselContainer.addEventListener('mouseleave', () => {
        carouselInterval = setInterval(nextImage, 2000);
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentImageIndex = index;
            updateCarousel();
        });
    });

    // Page transition animation
    document.addEventListener('DOMContentLoaded', () => {
        const overlay = document.getElementById('page-transition-overlay');
        const links = document.querySelectorAll('a:not([target="_blank"]):not([href*="#"])');

        links.forEach(link => {
            link.addEventListener('click', (e) => {
                const destination = link.href;

                // Check if the link is a valid internal link
                if (link.hostname === window.location.hostname) {
                    e.preventDefault();
                    
                    overlay.classList.add('is-visible');

                    setTimeout(() => {
                        window.location.href = destination;
                    }, 500);
                }
            });
        });

        // Hide the overlay when the page is fully loaded
        window.addEventListener('load', () => {
            overlay.classList.remove('is-visible');
        });
    });
</script>

</body>
</html>
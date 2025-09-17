<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna | SUARA KITA</title>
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
            min-height: 400px;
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
        .main-content {
            flex: 1;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .profile-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 2rem;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .profile-card, .profile-form {
            background-color: #FFFFFF;
            border: 1px solid #E5E7EB;
            box-shadow: 0 0 15px rgba(255, 0, 77, 0.2);
            border-radius: 0.75rem;
            padding: 2rem;
        }

        .profile-card {
            flex: 0 0 300px;
            min-height: 400px;
        }
        .profile-form {
            flex: 1;
            min-height: 400px;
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
            <a href="<?php echo base_url('user/statistik'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-chart-bar mr-3"></i>
                Statistik
            </a>
            <a href="<?php echo base_url('user/profile'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 active">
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

        <main class="main-content">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center w-full max-w-6xl mb-6 animate__animated animate__fadeInDown">
                <h1 class="text-3xl font-bold text-gray-900 mb-4 md:mb-0">Profil Pengguna</h1>
            </div>

            <div class="profile-container animate__animated animate__fadeInUp">
                
                <div class="profile-card">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <?php 
                            $profile_pic = !empty($user_data->profile_pic) ? $user_data->profile_pic : 'default.png';
                        ?>
                        <img src="<?php echo base_url('assets/uploads/profile/' . $profile_pic); ?>" alt="Foto Profil" class="rounded-full w-full h-full object-cover border-4 border-red-500">
                    </div>
                    <div class="text-center">
                        <h2 class="text-2xl font-bold text-gray-900 mb-1"><?php echo html_escape($user_data->nama); ?></h2>
                        <p class="text-gray-500 text-lg mb-4"><?php echo html_escape($user_data->email); ?></p>
                        
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <p class="text-sm text-gray-500">Akun terdaftar sejak</p>
                            <p class="text-gray-700 font-medium"><?php echo date('d M Y', strtotime($user_data->created_at)); ?></p>
                        </div>
                    </div>
                </div>

                <div class="profile-form">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Pengaturan Akun</h2>
                    <form id="edit-profile-form-data" action="<?php echo base_url('user/update_profile'); ?>" method="post" enctype="multipart/form-data">
                        
                        <input type="hidden" name="user_id" value="<?php echo html_escape($user_data->id); ?>">
                        
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 animate__animated animate__fadeIn" role="alert">
                                <span class="block sm:inline"><?php echo $this->session->flashdata('success'); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 animate__animated animate__fadeIn" role="alert">
                                <span class="block sm:inline"><?php echo $this->session->flashdata('error'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            <div>
                                <label for="nama" class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="<?php echo html_escape($user_data->nama); ?>" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-500 transition-colors duration-200" required>
                            </div>
                            <div>
                                <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                                <input type="email" id="email" name="email" value="<?php echo html_escape($user_data->email); ?>" class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-gray-200 cursor-not-allowed" readonly disabled>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="alamat" class="block text-gray-700 font-bold mb-2">Alamat Lengkap</label>
                            <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-500 transition-colors duration-200" placeholder="Contoh: Jl. Merdeka No.123, Kota Bekasi"><?php echo !empty($user_data->alamat) ? html_escape($user_data->alamat) : ''; ?></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                            <div>
                                <label for="tanggal_lahir" class="block text-gray-700 font-bold mb-2">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo !empty($user_data->tanggal_lahir) ? html_escape($user_data->tanggal_lahir) : ''; ?>" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-500 transition-colors duration-200">
                            </div>
                            <div>
                                <label for="telepon" class="block text-gray-700 font-bold mb-2">No. Telepon</label>
                                <input type="tel" id="telepon" name="telepon" value="<?php echo !empty($user_data->telepon) ? html_escape($user_data->telepon) : ''; ?>" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-red-500 transition-colors duration-200" placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <div class="flex justify-end space-x-4 mt-6">
                            <button type="submit" class="glow-button font-medium py-2 px-6 rounded-full inline-flex items-center">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        
        <footer class="bg-white border-t-2 border-gray-200 py-4 px-6 text-center text-sm text-gray-500 mt-6">
            <strong>Copyright &copy; 2023 SUARA KITA.</strong> All rights reserved.
        </footer>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    // Sidebar toggle for mobile
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Handle clicks outside the sidebar to close it on mobile
    document.addEventListener('click', function(event) {
        const isClickInside = sidebar.contains(event.target) || sidebarToggle.contains(event.target);
        if (window.innerWidth < 768 && !isClickInside && !sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.add('-translate-x-full');
        }
    });

    // Page transition animation
    document.addEventListener('DOMContentLoaded', () => {
        const overlay = document.getElementById('page-transition-overlay');
        const links = document.querySelectorAll('a');

        links.forEach(link => {
            link.addEventListener('click', (e) => {
                const destination = link.href;
                // Cek jika link tidak mengarah ke eksternal, tidak kosong, dan tidak memiliki hash
                if (link.hostname === window.location.hostname && link.getAttribute('target') !== '_blank' && !link.href.includes('#')) {
                    e.preventDefault();
                    overlay.classList.add('is-visible');
                    setTimeout(() => {
                        window.location.href = destination;
                    }, 500); // Waktu transisi 0.5s
                }
            });
        });

        // Sembunyikan overlay setelah halaman selesai dimuat
        window.addEventListener('load', () => {
            overlay.classList.remove('is-visible');
        });
    });
</script>

</body>
</html>
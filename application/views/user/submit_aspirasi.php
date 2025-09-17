<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi | SUARA KITA</title>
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
            <a href="<?php echo base_url('user/submit_aspirasi'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2 active">
                <i class="fas fa-edit mr-3"></i>
                Kirim Aspirasi
            </a>
            <a href="<?php echo base_url('user/statistik'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
                <i class="fas fa-chart-bar mr-3"></i>
                Statistik
            </a>
            <a href="<?php echo base_url('user/profile'); ?>" class="block py-3 px-4 rounded-xl transition duration-200 mb-2">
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

        <main class="flex-1 p-6 min-h-screen flex items-center justify-center">
            <div class="glow-card p-8 rounded-xl shadow-lg w-full max-w-2xl">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-6">Kirim Aspirasi Anda</h2>

                <?php echo validation_errors('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-4" role="alert">', '</div>'); ?>

                <?php echo form_open_multipart('user/submit_aspirasi_process'); ?>
                    <div class="mb-4">
                        <label for="judul" class="block text-gray-700 font-medium mb-2">Judul Aspirasi</label>
                        <input type="text" id="judul" name="judul" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500" value="<?php echo set_value('judul'); ?>">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Sifat Aspirasi</label>
                        <div class="flex flex-wrap gap-4">
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-red-600" name="sifat_aspirasi" value="Saran" <?php echo set_radio('sifat_aspirasi', 'Saran'); ?>>
                                <span class="ml-2 text-gray-700">Saran</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-red-600" name="sifat_aspirasi" value="Keluhan" <?php echo set_radio('sifat_aspirasi', 'Keluhan'); ?>>
                                <span class="ml-2 text-gray-700">Keluhan</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-red-600" name="sifat_aspirasi" value="Pertanyaan" <?php echo set_radio('sifat_aspirasi', 'Pertanyaan'); ?>>
                                <span class="ml-2 text-gray-700">Pertanyaan</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" class="form-radio text-red-600" name="sifat_aspirasi" value="Lainnya" <?php echo set_radio('sifat_aspirasi', 'Lainnya'); ?>>
                                <span class="ml-2 text-gray-700">Lainnya</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="kategori" class="block text-gray-700 font-medium mb-2">Ditujukan untuk</label>
                        <select id="kategori" name="kategori" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="">Pilih Kategori Utama</option>
                            <option value="pemerintah" <?php echo set_select('kategori', 'pemerintah'); ?>>Pemerintah</option>
                            <option value="kampus" <?php echo set_select('kategori', 'kampus'); ?>>Kampus</option>
                            <option value="perusahaan" <?php echo set_select('kategori', 'perusahaan'); ?>>Perusahaan</option>
                            <option value="organisasi" <?php echo set_select('kategori', 'organisasi'); ?>>Organisasi</option>
                            <option value="lainnya" <?php echo set_select('kategori', 'lainnya'); ?>>Lainnya</option>
                        </select>
                    </div>
                    
                    <div id="sub-kategori-container" class="mb-4 hidden">
                        <label for="sub_kategori" class="block text-gray-700 font-medium mb-2">Pilih Detail Tujuan</label>
                        <select id="sub-kategori" name="sub_kategori" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                            </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="lokasi" class="block text-gray-700 font-medium mb-2">Lokasi Terkait</label>
                            <input type="text" id="lokasi" name="lokasi_kejadian" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500" value="<?php echo set_value('lokasi_kejadian'); ?>">
                        </div>
                        <div>
                            <label for="tanggal" class="block text-gray-700 font-medium mb-2">Tanggal Terkait</label>
                            <input type="date" id="tanggal" name="tanggal_kejadian" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500" value="<?php echo set_value('tanggal_kejadian'); ?>">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="isi_pesan" class="block text-gray-700 font-medium mb-2">Isi Aspirasi Anda</label>
                        <textarea id="isi_pesan" name="isi_pesan" rows="6" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500"><?php echo set_value('isi_pesan'); ?></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2">Bukti Pendukung <span class="text-sm text-gray-500">(opsional, max 2MB)</span></label>
                        <input type="file" name="bukti_pendukung" id="bukti_pendukung" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-600 hover:file:bg-red-100 cursor-pointer"/>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="w-full glow-button text-white font-bold py-3 px-4 rounded-xl transition duration-300">
                            Kirim Aspirasi
                        </button>
                    </div>
                <?php echo form_close(); ?>
                
                <div class="text-center mt-4 text-sm">
                    <a href="<?php echo base_url('user'); ?>" class="text-gray-600 hover:text-red-500 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </main>
        
        <footer class="bg-white border-t-2 border-gray-200 py-4 px-6 text-center text-sm text-gray-500 mt-6">
            <strong>Copyright &copy; 2023 SUARA KITA.</strong> All rights reserved.
        </footer>
    </div>
</div>

<script>
    // Data for sub-categories
    const subKategoriData = {
        pemerintah: [
            "Kementerian Koordinator Bidang Politik, Hukum, dan Keamanan",
            "Kementerian Koordinator Bidang Perekonomian",
            "Kementerian Koordinator Bidang Pembangunan Manusia dan Kebudayaan",
            "Kementerian Koordinator Bidang Kemaritiman dan Investasi",
            "Kementerian Dalam Negeri",
            "Kementerian Luar Negeri",
            "KEMENTRIAN DEWAN PERWAKILAN BANGSAT",
            "Kementerian Pertahanan",
            "Kementerian Hukum dan Hak Asasi Manusia",
            "Kementerian Keuangan",
            "Kementerian Energi dan Sumber Daya Mineral",
            "Kementerian Perindustrian",
            "Kementerian Perdagangan",
            "Kementerian Pertanian",
            "Kementerian Lingkungan Hidup dan Kehutanan",
            "Kementerian Perhubungan",
            "Kementerian Kelautan dan Perikanan",
            "Kementerian Ketenagakerjaan",
            "Kementerian Pekerjaan Umum dan Perumahan Rakyat",
            "Kementerian Kesehatan",
            "Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi",
            "Kementerian Sosial",
            "Kementerian Agama",
            "Kementerian Pariwisata dan Ekonomi Kreatif",
            "Kementerian Komunikasi dan Informatika",
            "Kementerian Koperasi dan UKM",
            "Kementerian Pemberdayaan Perempuan dan Perlindungan Anak",
            "Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi",
            "Kementerian PPN/Bappenas",
            "Badan Intelijen Negara (BIN)",
            "Kepolisian Negara Republik Indonesia (POLRI)",
            "Kejaksaan Agung"
        ],
        kampus: [
            
            "Universitas Indonesia (UI)",
            "Institut Teknologi Bandung (ITB)",
            "Universitas Gadjah Mada (UGM)",
            "Institut Pertanian Bogor (IPB)",
            "Universitas Airlangga (UNAIR)",
            "Universitas Diponegoro (UNDIP)",
            "Universitas Padjadjaran (UNPAD)",
            "Universitas Brawijaya (UB)",
            "Universitas Sebelas Maret (UNS)",
            "Institut Teknologi Sepuluh Nopember (ITS)",
            "Universitas Hasanuddin (UNHAS)",
            "Universitas Indraprasta PGRI (UNINDRA)",
            "Universitas Sumatera Utara (USU)",
            "Universitas Udayana (UNUD)",
            "Universitas Pendidikan Indonesia (UPI)",
            "Universitas Negeri Yogyakarta (UNY)",
            "Universitas Negeri Jakarta (UNJ)",
            "Universitas Negeri Malang (UM)",
            "Universitas Syiah Kuala (USK)",
            "Universitas Riau (UNRI)",
            "Universitas Sriwijaya (UNSRI)",
            "Telkom University",
            "Universitas Bina Nusantara (BINUS)",
            "Universitas Katolik Parahyangan (UNPAR)",
            "Universitas Trisakti",
            "Universitas Pelita Harapan (UPH)",
            "Universitas Muhammadiyah Jakarta (UMJ)",
            "Universitas Kristen Indonesia (UKI)",
            "Universitas Krisnadwipayana (UNKRIS)",
            "Universitas Mercu Buana"
        ],
        perusahaan: [
            "PT Pertamina (Persero)",
            "PT Telekomunikasi Indonesia (Persero) Tbk",
            "PT Bank Mandiri (Persero) Tbk",
            "PT Gojek Indonesia",
            "PT Traveloka",
            "PT Tokopedia",
            "PT Bukalapak",
            "PT Indofood Sukses Makmur Tbk",
            "PT Astra International Tbk",
            "PT Unilever Indonesia Tbk",
            "PT HM Sampoerna Tbk",
            "PT Gudang Garam Tbk",
            "PT Mayora Indah Tbk",
            "PT Sinar Mas Group",
            "PT Djarum",
            "PT Adaro Energy Tbk",
            "PT PLN (Persero)",
            "PT Kereta Api Indonesia (Persero)",
            "PT Garuda Indonesia (Persero) Tbk",
            "PT Jasa Marga (Persero) Tbk"
        ],
        organisasi: [],
        lainnya: []
    };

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
        });
    });

    // Dynamic dropdown logic
    const kategoriSelect = document.getElementById('kategori');
    const subKategoriContainer = document.getElementById('sub-kategori-container');
    const subKategoriSelect = document.getElementById('sub-kategori');

    function populateSubKategori(kategori) {
        // Clear existing options
        subKategoriSelect.innerHTML = '';
        const data = subKategoriData[kategori];

        if (data && data.length > 0) {
            subKategoriContainer.classList.remove('hidden');
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item;
                option.textContent = item;
                subKategoriSelect.appendChild(option);
            });

            // Set the value from validation if it exists
            const savedValue = "<?php echo set_value('sub_kategori'); ?>";
            if (savedValue) {
                subKategoriSelect.value = savedValue;
            }

        } else {
            subKategoriContainer.classList.add('hidden');
        }
    }

    kategoriSelect.addEventListener('change', (e) => {
        const selectedKategori = e.target.value;
        populateSubKategori(selectedKategori);
    });

    // Initial check on page load to handle validation errors
    const initialKategori = kategoriSelect.value;
    if (initialKategori) {
        populateSubKategori(initialKategori);
    }
</script>

</body>
</html>
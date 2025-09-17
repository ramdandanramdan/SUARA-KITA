<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi | SUARA KITA</title>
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
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<div id="page-transition-overlay">
    <span class="transition-text">SUARA KITA!</span>
</div>

<div class="min-h-screen flex flex-col items-center justify-center p-4">
    <div class="glow-card p-8 rounded-lg w-full max-w-2xl animate__animated animate__fadeIn">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-2 md:mb-0">Detail Aspirasi</h2>
            <a href="<?php echo base_url('user'); ?>" class="glow-button py-2 px-6 rounded-full text-white font-medium text-sm transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <div class="space-y-6">
            <div class="animate__animated animate__fadeInUp animate__delay-1s">
                <div class="flex items-center mb-2">
                    <i class="fas fa-heading text-red-500 mr-3 text-lg"></i>
                    <label class="block text-sm font-semibold text-gray-700">Judul Aspirasi</label>
                </div>
                <p class="mt-1 text-2xl font-bold text-gray-900"><?php echo html_escape($aspirasi->judul); ?></p>
            </div>
            
            <div class="animate__animated animate__fadeInUp animate__delay-2s">
                <div class="flex items-center mb-2">
                    <i class="fas fa-bullseye text-yellow-500 mr-3 text-lg"></i>
                    <label class="block text-sm font-semibold text-gray-700">Tujuan</label>
                </div>
                <p class="mt-1 text-lg text-gray-900"><?php echo html_escape($aspirasi->sub_kategori); ?></p>
            </div>

            <div class="animate__animated animate__fadeInUp animate__delay-3s">
                <div class="flex items-center mb-2">
                    <i class="fas fa-comments text-blue-500 mr-3 text-lg"></i>
                    <label class="block text-sm font-semibold text-gray-700">Isi Pesan</label>
                </div>
                <p class="mt-1 text-lg text-gray-900 leading-relaxed bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <?php echo nl2br(html_escape($aspirasi->isi_pesan)); ?>
                </p>
            </div>

            <div class="animate__animated animate__fadeInUp animate__delay-4s">
                <div class="flex items-center mb-2">
                    <i class="fas fa-info-circle text-gray-500 mr-3 text-lg"></i>
                    <label class="block text-sm font-semibold text-gray-700">Status</label>
                </div>
                <?php 
                    $status = $aspirasi->status ?? 'menunggu';
                    $status_color = 'bg-gray-200 text-gray-700';
                    if ($status === 'diproses') {
                        $status_color = 'bg-yellow-200 text-yellow-700';
                    } elseif ($status === 'selesai') {
                        $status_color = 'bg-green-200 text-green-700';
                    }
                ?>
                <span class="py-1 px-4 rounded-full text-sm font-medium <?php echo $status_color; ?>"><?php echo html_escape(ucfirst($status)); ?></span>
            </div>
            
            <div class="animate__animated animate__fadeInUp animate__delay-5s">
                <div class="flex items-center mb-2">
                    <i class="fas fa-clock text-purple-500 mr-3 text-lg"></i>
                    <label class="block text-sm font-semibold text-gray-700">Tanggal Kirim</label>
                </div>
                <p class="mt-1 text-gray-900"><?php echo html_escape(date('d F Y, H:i', strtotime($aspirasi->created_at))); ?></p>
            </div>
        </div>
    </div>
</div>

<script>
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
</script>

</body>
</html>
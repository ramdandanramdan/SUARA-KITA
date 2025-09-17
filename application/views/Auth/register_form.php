<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | SUARA KITA</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            background-color: #1F1F1F;
        }

        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
            background: #1F1F1F;
        }

        /* Fire Animation */
        .animated-bg .fire-particle {
            position: absolute;
            bottom: -50px;
            width: 2px;
            height: 15px;
            background: #FF004D;
            filter: blur(1px);
            opacity: 0;
            animation: move-fire linear infinite;
        }

        @keyframes move-fire {
            0% {
                transform: translateY(0);
                opacity: 0;
                background: #FF004D;
            }
            20% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh);
                opacity: 0;
                background: #F8B400;
            }
        }

        .login-card {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px rgba(255, 0, 77, 0.3);
            animation: fadeIn 1s ease-out;
            z-index: 10;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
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

        .input-field:focus {
            border-color: #FF004D;
            box-shadow: 0 0 0 2px rgba(255, 0, 77, 0.3);
        }

        .logo-text {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1F1F1F;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .logo-text .suara {
            color: #FF004D;
            font-weight: 800;
            text-shadow: 0 0 5px rgba(255, 0, 77, 0.5);
        }
        
    </style>
</head>
<body class="flex items-center justify-center min-h-screen relative">
    
    <div class="animated-bg" id="fire-container"></div>

    <div class="login-card p-8 rounded-lg w-full max-w-md mx-4 md:mx-0">
        <div class="logo-text">
            <span class="suara">SUARA</span> KITA
        </div>
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-900">
            Daftar Akun
        </h2>
        <?php echo validation_errors('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4">', '</div>'); ?>
        
        <?php echo form_open('auth/register'); ?>
            <div class="mb-4">
                <label for="nama" class="block text-gray-700 font-medium mb-2">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="input-field shadow-sm appearance-none border-2 border-gray-200 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none transition-all duration-300" value="<?php echo set_value('nama'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" class="input-field shadow-sm appearance-none border-2 border-gray-200 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none transition-all duration-300" value="<?php echo set_value('email'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="username" class="block text-gray-700 font-medium mb-2">Username</label>
                <input type="text" id="username" name="username" class="input-field shadow-sm appearance-none border-2 border-gray-200 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none transition-all duration-300" value="<?php echo set_value('username'); ?>" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                <input type="password" id="password" name="password" class="input-field shadow-sm appearance-none border-2 border-gray-200 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none transition-all duration-300" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="glow-button font-medium py-3 px-6 rounded-full inline-flex items-center justify-center w-full">Daftar</button>
            </div>
        <?php echo form_close(); ?>
        <p class="mt-6 text-center text-gray-600">Sudah punya akun? <a href="<?php echo base_url('auth/login'); ?>" class="text-red-600 font-semibold hover:underline">Masuk di sini</a></p>
    </div>

    <script>
        // JavaScript untuk membuat partikel api
        const fireContainer = document.getElementById('fire-container');

        function createFireParticle() {
            const fireParticle = document.createElement('span');
            fireParticle.className = 'fire-particle';
            fireContainer.appendChild(fireParticle);

            const size = Math.random() * 5 + 2; // Ukuran partikel bervariasi
            const duration = Math.random() * 2 + 10; // Durasi animasi bervariasi
            const left = Math.random() * 100; // Posisi horizontal acak

            fireParticle.style.width = `${size}px`;
            fireParticle.style.height = `${size * 3}px`;
            fireParticle.style.left = `${left}%`;
            fireParticle.style.animationDuration = `${duration}s`;

            // Hapus partikel setelah animasi selesai
            fireParticle.addEventListener('animationend', () => {
                fireParticle.remove();
            });
        }

        // Buat partikel setiap 100ms
        setInterval(createFireParticle, 100);
    </script>
</body>
</html>
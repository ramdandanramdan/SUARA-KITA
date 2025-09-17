<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape(ucwords(str_replace('-', ' ', $layanan))); ?> | SUARA KITA</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal flex items-center justify-center min-h-screen">

<div class="min-h-screen flex flex-col items-center justify-center p-4">
    <div class="bg-white p-8 rounded-lg shadow-lg text-center">
        <div class="text-6xl text-red-500 mb-4 animate__animated animate__bounceIn">
            <i class="fas fa-cogs"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Halaman <?php echo html_escape(ucwords(str_replace('-', ' ', $layanan))); ?></h1>
        <p class="text-gray-600 mb-6">Halaman ini sedang dalam tahap pengembangan. Mohon tunggu informasi lebih lanjut.</p>
        <a href="<?php echo base_url('user'); ?>" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

</body>
</html>
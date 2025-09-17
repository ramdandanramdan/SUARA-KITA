<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Detail Aspirasi | Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<div class="flex flex-col md:flex-row">
    <aside class="bg-gray-800 text-white w-full md:w-64 space-y-6 py-7 px-2 absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out">
        <div class="text-white text-2xl font-semibold flex items-center justify-center mb-6">
            <span class="text-red-500 font-bold">SUARA</span> KITA
        </div>
        <nav>
            <a href="<?php echo base_url('admin'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-red-700 hover:text-white font-semibold mb-2">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>
            <a href="<?php echo base_url('admin/manajemen_aspirasi'); ?>" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white font-semibold text-gray-400">
                <i class="fas fa-envelope mr-3"></i>
                Manajemen Aspirasi
            </a>
        </nav>
    </aside>

    <div class="flex-1 overflow-x-hidden overflow-y-auto">
        <header class="flex justify-between items-center py-4 px-6 bg-white border-b-4 border-red-600">
            <div class="flex items-center">
                <h1 class="text-2xl font-semibold text-gray-700">Detail Aspirasi</h1>
            </div>
            <div class="flex items-center">
                <a href="<?php echo base_url('auth/logout'); ?>" class="flex items-center text-gray-600 hover:text-red-600 transition-colors duration-200">
                    <span class="mr-2 text-sm font-medium">Logout</span>
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 bg-gray-100 min-h-screen">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-700">Kelola Aspirasi</h2>
                    <a href="<?php echo base_url('admin'); ?>" class="text-gray-600 hover:text-red-500">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>

                <?php if($this->session->flashdata('success')): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo $this->session->flashdata('success'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?php echo $this->session->flashdata('error'); ?></span>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/update_aspirasi_data'); ?>
                    <input type="hidden" name="id" value="<?php echo html_escape($aspirasi->id); ?>">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Pengirim</label>
                        <p class="text-gray-900"><?php echo html_escape($aspirasi->user_nama); ?></p>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="judul">
                            Judul
                        </label>
                        <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="judul" type="text" name="judul" value="<?php echo html_escape($aspirasi->judul); ?>">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="kategori">
                            Ditujukan
                        </label>
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="kategori" name="kategori">
                            <option value="pemerintah" <?php echo ($aspirasi->kategori === 'pemerintah') ? 'selected' : ''; ?>>Pemerintah</option>
                            <option value="perusahaan" <?php echo ($aspirasi->kategori === 'perusahaan') ? 'selected' : ''; ?>>Perusahaan</option>
                            <option value="organisasi" <?php echo ($aspirasi->kategori === 'organisasi') ? 'selected' : ''; ?>>Organisasi</option>
                            <option value="lainnya" <?php echo ($aspirasi->kategori === 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="isi_pesan">
                            Isi Pesan
                        </label>
                        <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="isi_pesan" name="isi_pesan" rows="6"><?php echo html_escape($aspirasi->isi_pesan); ?></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="status">
                            Status
                        </label>
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="status" name="status">
                            <option value="menunggu" <?php echo ($aspirasi->status === 'menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="diproses" <?php echo ($aspirasi->status === 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                            <option value="selesai" <?php echo ($aspirasi->status === 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-between">
                        <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                            Perbarui Aspirasi
                        </button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </main>

        <footer class="bg-white border-t-4 border-gray-200 py-4 px-6 text-center text-sm text-gray-600">
            <strong>Copyright &copy; 2023 SUARA KITA.</strong> All rights reserved.
        </footer>
    </div>
</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Detail Aspirasi | Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/dist/css/adminlte.min.css'); ?>">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?php echo base_url('auth/logout'); ?>" class="nav-link">Logout</a>
            </li>
        </ul>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <span class="brand-text font-weight-light">SUARA KITA</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <a href="#" class="d-block">Halo, <?php echo $this->session->userdata('nama'); ?> (Admin)</a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="<?php echo base_url('admin'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fas fa-envelope"></i>
                            <p>Manajemen Aspirasi</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Detail Aspirasi</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $this->session->flashdata('success'); ?>
                            </div>
                        <?php endif; ?>
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Edit Aspirasi</h3>
                            </div>
                            <?php echo form_open('admin/update_aspirasi_data'); ?>
                                <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo html_escape($aspirasi->id); ?>">
                                    <p><strong>Dari:</strong> <?php echo html_escape($aspirasi->user_nama); ?> (<?php echo html_escape($aspirasi->user_email); ?>)</p>
                                    <div class="form-group">
                                        <label for="judul">Judul Aspirasi:</label>
                                        <input type="text" name="judul" id="judul" class="form-control" value="<?php echo html_escape($aspirasi->judul); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="isi_pesan">Isi Aspirasi:</label>
                                        <textarea name="isi_pesan" id="isi_pesan" class="form-control" rows="5" required><?php echo html_escape($aspirasi->isi_pesan); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="kategori">Ditujukan untuk:</label>
                                        <select name="kategori" id="kategori" class="form-control" required>
                                            <option value="rakyat" <?php echo ($aspirasi->kategori == 'rakyat') ? 'selected' : ''; ?>>DPR/Pemerintah</option>
                                            <option value="mahasiswa" <?php echo ($aspirasi->kategori == 'mahasiswa') ? 'selected' : ''; ?>>Kampus</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="status">Status:</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="menunggu" <?php echo ($aspirasi->status == 'menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                                            <option value="diproses" <?php echo ($aspirasi->status == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                                            <option value="selesai" <?php echo ($aspirasi->status == 'selesai') ? 'selected' : ''; ?>>Selesai</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Perbarui Aspirasi</button>
                                    <a href="<?php echo base_url('admin/delete_aspirasi/' . $aspirasi->id); ?>" class="btn btn-danger float-right" onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?');">Hapus</a>
                                </div>
                            <?php echo form_close(); ?>
                        </div>
                        <a href="<?php echo base_url('admin'); ?>" class="btn btn-default">Kembali ke Dashboard</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/dist/js/adminlte.min.js'); ?>"></script>
</body>
</html>
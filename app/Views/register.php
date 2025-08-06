<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi</title>

    <!-- Tambahkan Bootstrap dan file CSS -->
    <link rel="stylesheet" href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style-log.css') ?>">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Form Registrasi</h4>
            </div>
            <div class="card-body">
                <!-- Tampilkan pesan error (jika ada) -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error'); ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register/register_process') ?>" method="POST">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" required>
                    </div>
                    <div class="form-group mt-3">
                        <label for="kota">Kota</label>
                        <select class="form-control" name="kota" required>
                            <option>Sleman</option>
                            <option>Jogja</option>
                            <option>Bantul</option>
                            <option>Gunung Kidul</option>
                            <option>Kulon Progo</option>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat Lengkap" required></textarea>
                    </div>
                    <div class="form-group mt-3">
                        <label for="email">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" required>
                        <small class="form-text text-muted">Kami tidak akan membagikan email Anda kepada siapapun.</small>
                    </div>
                    <div class="form-group mt-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
                    </div>
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-success w-100">Register</button>
                    </div>
                </form>
                <div class="mt-3 text-center">
                    <p>Sudah punya akun? <a href="<?= base_url('login'); ?>">Masuk</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

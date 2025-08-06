<!DOCTYPE html>
<html>
<head>
    <title>Masuk</title>

    <!-- Link Bootstrap dan CSS lainnya -->
    <link rel="stylesheet" href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('css/style-log.css'); ?>">

</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Masuk</h4>
                    </div>
                    <div class="card-body">
                        <!-- Tampilkan pesan error (jika ada) -->
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error'); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Form Login -->
                        <form action="<?= base_url('login') ?>" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Masukkan Email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan Password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Masuk</button>
                            </div>
                        </form>
                        <div class="mt-3 text-center">
                            <p>Belum punya akun? <a href="<?= base_url('register'); ?>">Daftar</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

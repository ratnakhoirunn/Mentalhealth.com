<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.css') ?>">
</head>
<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header text-center bg-primary text-white">
                        <h3>Edit Profil</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('error'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= session()->getFlashdata('success'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('profil/update') ?>" method="POST">
                            <!-- Nama -->
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?= isset($user['nama']) ? esc($user['nama']) : '' ?>" required>
                            </div>
                            <!-- Kota -->
                            <div class="mb-3">
                                <label for="kota" class="form-label">Kota</label>
                                <select class="form-select" id="kota" name="kota" required>
                                    <option <?= $user['kota'] === 'Sleman' ? 'selected' : '' ?>>Sleman</option>
                                    <option <?= $user['kota'] === 'Jogja' ? 'selected' : '' ?>>Jogja</option>
                                    <option <?= $user['kota'] === 'Bantul' ? 'selected' : '' ?>>Bantul</option>
                                    <option <?= $user['kota'] === 'Gunung Kidul' ? 'selected' : '' ?>>Gunung Kidul</option>
                                    <option <?= $user['kota'] === 'Kulon Progo' ? 'selected' : '' ?>>Kulon Progo</option>
                                </select>
                            </div>
                            <!-- Alamat -->
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= isset($user['alamat']) ? esc($user['alamat']) : '' ?></textarea>
                            </div>
                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= isset($user['email']) ? esc($user['email']) : '' ?>" readonly>
                            </div>
                            <!-- Password Lama -->
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Password Lama</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" 
                                       placeholder="Masukkan password lama" required>
                                <small class="text-muted">Masukkan password lama untuk verifikasi.</small>
                            </div>
                            <!-- Password Baru -->
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                            </div>
                            <!-- Submit Button -->
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                                <a href="<?= base_url('profil') ?>" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>

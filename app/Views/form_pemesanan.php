<!DOCTYPE html>
<html>
<head>
    <title>Form Pemesanan Paket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 600px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Pemesanan - <?= $nama_paket; ?></h2>
        <p>Silakan isi data diri Anda untuk memesan paket konsultasi.</p>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success d-flex justify-content-between align-items-center">
                <span><?= session()->getFlashdata('success') ?></span>
                <a href="<?= base_url(); ?>" class="btn btn-success btn-sm">Kembali ke Beranda</a>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pemesanan/simpan'); ?>" method="post">
            <input type="hidden" name="paket_id" value="<?= $paket_id; ?>">

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor Handphone</label>
                <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan Tambahan (Opsional)</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
        </form>
    </div>
</body>
</html>
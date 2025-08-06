<!DOCTYPE html>
<html>
<head>
    <title>Edit Pesanan Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 600px; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Pemesanan - <?= $nama_paket; ?></h2>
        <p>Ubah detail pesanan Anda di bawah ini.</p>

        <form action="<?= base_url('pemesanan/update'); ?>" method="post">
            <input type="hidden" name="id" value="<?= $pesanan['id']; ?>">
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= $pesanan['nama']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor Handphone</label>
                <input type="tel" class="form-control" id="no_hp" name="no_hp" value="<?= $pesanan['no_hp']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= $pesanan['alamat']; ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan Tambahan (Opsional)</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="3"><?= $pesanan['pesan']; ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-success">Perbarui Pesanan</button>
            <a href="<?= base_url('pemesanan/daftar'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
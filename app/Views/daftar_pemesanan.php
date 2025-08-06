<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pesanan Anda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 900px; margin-top: 50px; }
        .table th, .table td { vertical-align: middle; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Riwayat Pesanan Anda</h2>
        <p>Berikut adalah daftar paket konsultasi yang telah Anda pesan.</p>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success mt-3" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($pemesanan)): ?>
            <div class="alert alert-info mt-3" role="alert">
                Anda belum memiliki riwayat pesanan.
            </div>
        <?php else: ?>
            <table class="table table-striped table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Paket</th>
                        <th>Tanggal Pesan</th>
                        <th>Status</th>
                        <th>Aksi</th> </tr>
                </thead>
                <tbody>
                    <?php foreach ($pemesanan as $pesanan): ?>
                    <tr>
                        <td><?= $pesanan['id']; ?></td>
                        <td>
                            <?php 
                                $paket_info = [1 => 'Paket Super', 2 => 'Paket Superplus', 3 => 'Paket Bundle'];
                                echo $paket_info[$pesanan['paket_id']] ?? 'Tidak Diketahui';
                            ?>
                        </td>
                        <td><?= date('d F Y', strtotime($pesanan['created_at'])); ?></td>
                        <td><span class="badge bg-warning text-dark">Menunggu Pembayaran</span></td>
                        <td>
                            <a href="<?= base_url('pemesanan/edit/' . $pesanan['id']); ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?= base_url('pemesanan/hapus/' . $pesanan['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        <a href="<?= base_url(); ?>" class="btn btn-secondary mt-3">Kembali ke Beranda</a>
    </div>
</body>
</html>